<?php

use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\PortfolioProfile;
use App\Models\Project;
use App\Models\Talk;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

function capturePortfolioQueries(Closure $action): array
{
    DB::enableQueryLog();
    DB::flushQueryLog();

    try {
        $action();

        return DB::getQueryLog();
    } finally {
        DB::disableQueryLog();
        DB::flushQueryLog();
    }
}

dataset('cached portfolio content', [
    'experiences' => [Experience::class, 'experiences', 'title', '/'],
    'projects' => [Project::class, 'projects', 'name', '/projects'],
    'posts' => [BlogPost::class, 'posts', 'title', '/blog'],
    'talks' => [Talk::class, 'talks', 'title', '/speaks'],
]);

test('warm public list detail and page requests do not repeat database queries', function (string $model, string $endpoint, string $title, string $page) {
    PortfolioProfile::factory()->create();
    $record = $model::factory()->create();
    $this->getJson("/api/v1/$endpoint")->assertOk();
    $this->get($page)->assertOk();

    $queries = capturePortfolioQueries(function () use ($endpoint, $record, $page): void {
        $this->getJson("/api/v1/$endpoint")->assertOk()->assertJsonPath('data.0.id', $record->slug);
        $this->getJson("/api/v1/$endpoint/$record->slug")->assertOk()->assertJsonPath('data.id', $record->slug);
        $this->get($page)->assertOk();
    });

    expect($queries)->toBeEmpty();
})->with('cached portfolio content');

test('model edits publication changes and deletions invalidate cached public content', function (string $model, string $endpoint, string $titleField) {
    $record = $model::factory()->create();
    $this->getJson("/api/v1/$endpoint")->assertOk()->assertJsonCount(1, 'data');

    $record->update([$titleField => 'Updated cached content']);
    $this->getJson("/api/v1/$endpoint/$record->slug")->assertOk()->assertJsonPath("data.$titleField", 'Updated cached content');
    $record->update(['is_published' => false]);
    $this->getJson("/api/v1/$endpoint")->assertOk()->assertJsonCount(0, 'data');
    $this->getJson("/api/v1/$endpoint/$record->slug")->assertNotFound();
    $record->update(['is_published' => true]);
    $this->getJson("/api/v1/$endpoint")->assertOk()->assertJsonCount(1, 'data');
    $record->delete();
    $this->getJson("/api/v1/$endpoint")->assertOk()->assertJsonCount(0, 'data');
    $this->getJson("/api/v1/$endpoint/$record->slug")->assertNotFound();
})->with('cached portfolio content');

test('creating published content clears an empty cached collection', function (string $model, string $endpoint) {
    $this->getJson("/api/v1/$endpoint")->assertOk()->assertJsonCount(0, 'data');

    $model::factory()->create();

    $this->getJson("/api/v1/$endpoint")->assertOk()->assertJsonCount(1, 'data');
})->with('cached portfolio content');

test('profile cache is shared with pages and resume and invalidates on updates', function () {
    $profile = PortfolioProfile::factory()->create(['resume_url' => 'https://example.com/old']);
    $this->getJson('/api/v1/profile')->assertOk();
    $this->get('/')->assertOk();

    $queries = capturePortfolioQueries(function (): void {
        $this->getJson('/api/v1/profile')->assertOk();
        $this->get('/')->assertOk();
        $this->get('/resume')->assertRedirect('https://example.com/old');
    });

    expect($queries)->toBeEmpty();
    $profile->update(['name' => 'Changed profile', 'resume_url' => 'https://example.com/new']);
    $this->getJson('/api/v1/profile')->assertOk()->assertJsonPath('data.name', 'Changed profile');
    $this->get('/resume')->assertRedirect('https://example.com/new');
});

test('cache expires after ten minutes and refreshes content from the database', function () {
    $record = Project::factory()->create(['name' => 'Before expiry']);
    $this->getJson('/api/v1/projects')->assertOk();
    Project::whereKey($record->id)->update(['name' => 'After expiry']);
    $this->getJson('/api/v1/projects')->assertOk()->assertJsonPath('data.0.name', 'Before expiry');

    $this->travel(11)->minutes();
    $queries = capturePortfolioQueries(function (): void {
        $this->getJson('/api/v1/projects')->assertOk()->assertJsonPath('data.0.name', 'After expiry');
    });

    expect($queries)->not->toBeEmpty();
});

test('scheduled posts become visible from a warm cache at their publication time', function () {
    $this->freezeTime();
    BlogPost::factory()->create(['published_at' => now()->addMinute()]);
    $this->getJson('/api/v1/posts')->assertOk()->assertJsonCount(0, 'data');

    $this->travel(2)->minutes();
    $queries = capturePortfolioQueries(function (): void {
        $this->getJson('/api/v1/posts')->assertOk()->assertJsonCount(1, 'data');
    });

    expect($queries)->toBeEmpty();
});

test('filtered paginated API results use cached data without mixing results', function () {
    Project::factory()->create(['name' => 'Web Alpha', 'category' => 'Web']);
    Project::factory()->create(['name' => 'Web Beta', 'category' => 'Web']);
    Project::factory()->create(['name' => 'Mobile App', 'category' => 'Mobile']);
    $this->getJson('/api/v1/projects')->assertOk();

    $queries = capturePortfolioQueries(function (): void {
        $this->getJson('/api/v1/projects?category=Web&search=Web&perPage=1&page=2')->assertOk()
            ->assertJsonPath('meta.total', 2)->assertJsonPath('meta.current_page', 2)
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Web Beta');
        $this->getJson('/api/v1/projects?category=Mobile')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Mobile App');
    });

    expect($queries)->toBeEmpty();
    $this->getJson('/api/v1/projects?page=0')->assertUnprocessable()->assertJsonValidationErrors('page');
});

test('rolled back edits do not change the public cached content', function () {
    $record = Project::factory()->create(['name' => 'Committed content']);
    $this->getJson('/api/v1/projects')->assertOk();

    try {
        DB::transaction(function () use ($record): void {
            $record->update(['name' => 'Uncommitted content']);
            throw new RuntimeException('Rollback this edit');
        });
    } catch (RuntimeException $exception) {
        expect($exception->getMessage())->toBe('Rollback this edit');
    }

    $this->getJson('/api/v1/projects')->assertOk()->assertJsonPath('data.0.name', 'Committed content');
    $this->assertDatabaseHas('projects', ['id' => $record->id, 'name' => 'Committed content']);
});

test('admin listings remain live and do not reuse cached public data', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $project = Project::factory()->create();
    $this->getJson('/api/v1/projects')->assertOk();
    Project::whereKey($project->id)->update(['name' => 'Live admin content']);

    $this->actingAs($admin)->getJson('/api/v1/admin/projects')->assertOk()->assertJsonPath('data.0.name', 'Live admin content');
    $this->getJson('/api/v1/projects')->assertOk()->assertJsonPath('data.0.name', $project->name);
});

test('file cache persists serialized content without caching model objects', function () {
    config([
        'cache.stores.portfolio-testing' => ['driver' => 'file', 'path' => storage_path('framework/testing/portfolio-cache')],
        'portfolio.cache_store' => 'portfolio-testing',
    ]);
    $project = Project::factory()->create();

    try {
        $this->getJson('/api/v1/projects')->assertOk();
        $queries = capturePortfolioQueries(function () use ($project): void {
            $this->getJson("/api/v1/projects/$project->slug")->assertOk()->assertJsonPath('data.id', $project->slug);
        });

        expect($queries)->toBeEmpty();
    } finally {
        Cache::store('portfolio-testing')->flush();
    }
});
