<?php

use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\PortfolioProfile;
use App\Models\Project;
use App\Models\Talk;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function portfolioPayload(string $key): array
{
    $source = json_decode(file_get_contents(database_path('seeders/data/portfolio.json')), true, flags: JSON_THROW_ON_ERROR);

    return [...$source[$key][0], 'id' => 'new-test-content'];
}

dataset('portfolio content', [
    'experiences' => [Experience::class, 'experiences', 'title'],
    'projects' => [Project::class, 'projects', 'name'],
    'posts' => [BlogPost::class, 'posts', 'title'],
    'talks' => [Talk::class, 'talks', 'title'],
]);

test('public pages read published content from the database', function (string $model, string $endpoint, string $titleField) {
    PortfolioProfile::factory()->create();
    $record = $model::factory()->create([$titleField => 'Content from database']);
    $model::factory()->create(['is_published' => false]);
    [$path, $prop] = match ($endpoint) {
        'experiences' => ['/', 'experiences'],
        'projects' => ['/projects', 'projects'],
        'posts' => ['/blog', 'posts'],
        'talks' => ['/speaks', 'talks'],
    };

    $this->get($path)->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has($prop, 1)
        ->where("$prop.0.id", $record->slug)
        ->where("$prop.0.$titleField", 'Content from database'));
})->with('portfolio content');

test('public APIs only list and show published content', function (string $model, string $endpoint) {
    $published = $model::factory()->create();
    $draft = $model::factory()->create(['is_published' => false]);

    $this->getJson("/api/v1/$endpoint")->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $published->slug);
    $this->getJson("/api/v1/$endpoint/$published->slug")->assertOk()->assertJsonPath('data.id', $published->slug);
    $this->getJson("/api/v1/$endpoint/$draft->slug")->assertNotFound();
    $this->getJson("/api/v1/$endpoint/missing-content")->assertNotFound();
})->with('portfolio content');

test('public API supports search category filtering and bounded pagination', function () {
    Project::factory()->create(['name' => 'Website Komunitas', 'category' => 'Web application']);
    Project::factory()->create(['name' => 'Mobile App', 'category' => 'Mobile app']);

    $this->getJson('/api/v1/projects?search=Komunitas&category=Web%20application&perPage=1')
        ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.name', 'Website Komunitas');
    $this->getJson('/api/v1/projects?perPage=1000')->assertUnprocessable()->assertJsonValidationErrors('perPage');
});

test('scheduled blog posts remain hidden until their publication date', function () {
    $post = BlogPost::factory()->create(['published_at' => now()->addDay()]);

    $this->getJson('/api/v1/posts')->assertOk()->assertJsonCount(0, 'data');
    $this->getJson("/api/v1/posts/$post->slug")->assertNotFound();
});

test('profile API returns database settings without exposing account data', function () {
    PortfolioProfile::factory()->create(['name' => 'Database Name']);
    User::factory()->create();

    $this->getJson('/api/v1/profile')->assertOk()->assertJsonPath('data.name', 'Database Name')
        ->assertJsonMissingPath('data.password')->assertJsonMissingPath('data.isAdmin');
});

test('admin CRUD creates drafts publishes partial updates and deletes content', function (string $model, string $endpoint, string $titleField) {
    $admin = User::factory()->create(['is_admin' => true]);
    $payload = portfolioPayload($endpoint);
    $this->actingAs($admin);

    $this->postJson("/api/v1/admin/$endpoint", $payload)->assertCreated()->assertJsonPath('data.id', 'new-test-content');
    $record = $model::where('slug', 'new-test-content')->firstOrFail();
    $this->assertDatabaseHas($record->getTable(), ['slug' => 'new-test-content', 'is_published' => false]);
    $this->getJson("/api/v1/$endpoint/new-test-content")->assertNotFound();
    $this->getJson("/api/v1/admin/$endpoint/new-test-content")->assertOk();
    $this->getJson("/api/v1/admin/$endpoint")->assertOk()->assertJsonCount(1, 'data');
    $this->patchJson("/api/v1/admin/$endpoint/new-test-content", [$titleField => 'Updated from API', 'isPublished' => true])
        ->assertOk()->assertJsonPath("data.$titleField", 'Updated from API');
    $this->getJson("/api/v1/$endpoint/new-test-content")->assertOk()->assertJsonPath("data.$titleField", 'Updated from API');
    $this->assertDatabaseHas($record->getTable(), ['slug' => 'new-test-content', $titleField => 'Updated from API', 'is_published' => true]);
    $this->deleteJson("/api/v1/admin/$endpoint/new-test-content")->assertNoContent();
    $this->assertModelMissing($record);
})->with('portfolio content');

test('guests and ordinary accounts cannot manage content', function (string $model, string $endpoint) {
    $record = $model::factory()->create();
    $user = User::factory()->create();

    foreach (['post' => "/api/v1/admin/$endpoint", 'patch' => "/api/v1/admin/$endpoint/$record->slug", 'delete' => "/api/v1/admin/$endpoint/$record->slug"] as $method => $url) {
        $this->json(strtoupper($method), $url, [])->assertUnauthorized();
    }

    $this->actingAs($user);

    foreach (['get' => "/api/v1/admin/$endpoint", 'post' => "/api/v1/admin/$endpoint", 'patch' => "/api/v1/admin/$endpoint/$record->slug", 'delete' => "/api/v1/admin/$endpoint/$record->slug"] as $method => $url) {
        $this->json(strtoupper($method), $url, [])->assertForbidden();
    }

    $this->assertModelExists($record);
})->with('portfolio content');

test('unverified admins cannot manage content', function () {
    $admin = User::factory()->unverified()->create(['is_admin' => true]);

    $this->actingAs($admin)->postJson('/api/v1/admin/projects', portfolioPayload('projects'))->assertForbidden();
});

test('validation rejects duplicate slugs unsafe URLs and incomplete photo metadata', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $post = BlogPost::factory()->create();
    $this->actingAs($admin);

    $this->postJson('/api/v1/admin/posts', [...portfolioPayload('posts'), 'id' => $post->slug])
        ->assertUnprocessable()->assertJsonValidationErrors('id');
    $this->patchJson("/api/v1/admin/posts/$post->slug", ['photos' => [['alt' => 'Photo', 'caption' => 'Caption', 'width' => 100, 'height' => 100]]])
        ->assertUnprocessable()->assertJsonValidationErrors('photos.0.src');
    $this->patchJson("/api/v1/admin/posts/$post->slug", ['sourceUrl' => 'javascript:alert(1)'])
        ->assertUnprocessable()->assertJsonValidationErrors('sourceUrl');
    $this->patchJson("/api/v1/admin/posts/$post->slug", ['cover' => ['src' => '/images/../secret.png', 'alt' => 'x', 'caption' => 'x', 'width' => 1, 'height' => 1]])
        ->assertUnprocessable()->assertJsonValidationErrors('cover.src');
    $this->patchJson("/api/v1/admin/posts/$post->slug", ['title' => null])
        ->assertUnprocessable()->assertJsonValidationErrors('title');
});

test('profile updates appear in Inertia pages and resume redirects', function () {
    $profile = PortfolioProfile::factory()->create();
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->patchJson('/api/v1/admin/profile', ['name' => 'New Name', 'resumeUrl' => 'https://example.com/new-resume'])
        ->assertOk()->assertJsonPath('data.name', 'New Name');
    $this->assertDatabaseHas('portfolio_profiles', ['id' => $profile->id, 'name' => 'New Name']);
    $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->where('portfolioProfile.name', 'New Name'));
    $this->get('/resume')->assertRedirect('https://example.com/new-resume');
});

test('profile and media management require admin access and reject unsafe settings', function () {
    PortfolioProfile::factory()->create();
    $this->patchJson('/api/v1/admin/profile', [])->assertUnauthorized();
    $this->postJson('/api/v1/admin/media', [])->assertUnauthorized();
    $user = User::factory()->create();
    $this->actingAs($user)->patchJson('/api/v1/admin/profile', [])->assertForbidden();
    $this->postJson('/api/v1/admin/media', [])->assertForbidden();
    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin)->patchJson('/api/v1/admin/profile', ['socialLinks' => [['label' => 'Bad', 'href' => 'javascript:alert(1)', 'icon' => 'unknown']]])
        ->assertUnprocessable()->assertJsonValidationErrors(['socialLinks.0.href', 'socialLinks.0.icon']);
    $this->patchJson('/api/v1/admin/profile', ['banners' => ['projects' => '/images/banner.png']])
        ->assertUnprocessable()->assertJsonValidationErrors(['banners.blog', 'banners.talks']);
});

test('admin image uploads return reusable metadata and reject non-images', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['is_admin' => true]);
    $image = UploadedFile::fake()->createWithContent('photo.jpeg', file_get_contents(public_path('images/speaks/himatifta-web-launch-class-materi.jpeg')));

    $response = $this->actingAs($admin)->postJson('/api/v1/admin/media', ['image' => $image, 'alt' => 'Uploaded image', 'caption' => 'Caption']);

    $response->assertCreated()->assertJsonPath('data.width', 960)->assertJsonPath('data.height', 1280);
    Storage::disk('public')->assertExists(str_replace('/storage/', '', $response->json('data.src')));
    $this->postJson('/api/v1/admin/media', ['image' => UploadedFile::fake()->create('script.php', 1), 'alt' => 'Invalid', 'caption' => 'Invalid'])
        ->assertUnprocessable()->assertJsonValidationErrors('image');
});

test('rerunning the content seeder preserves edits and does not duplicate data', function () {
    $this->seed(PortfolioSeeder::class);
    $post = BlogPost::firstOrFail();
    $post->update(['title' => 'Edited by admin']);
    $this->seed(PortfolioSeeder::class);

    $this->assertDatabaseCount('portfolio_profiles', 1);
    $this->assertDatabaseCount('experiences', 4);
    $this->assertDatabaseCount('projects', 4);
    $this->assertDatabaseCount('blog_posts', 5);
    $this->assertDatabaseCount('talks', 4);
    $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'title' => 'Edited by admin']);
});

test('admin command requires an existing account and can grant and revoke access', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->artisan('portfolio:admin', ['email' => $user->email])->assertSuccessful();
    expect($user->fresh()->is_admin)->toBeTrue();
    $this->artisan('portfolio:admin', ['email' => $user->email, '--revoke' => true])->assertSuccessful();
    expect($user->fresh()->is_admin)->toBeFalse();
    $this->artisan('portfolio:admin', ['email' => 'missing@example.test'])->assertFailed();
    $this->assertDatabaseCount('users', 1);
});
