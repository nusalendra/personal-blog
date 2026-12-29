<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\BlogPost;
use App\Models\PortfolioProfile;
use Database\Seeders\PortfolioSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('visitors can read public portfolio pages without signing in', function (string $routeName, string $component) {
    $this->seed(PortfolioSeeder::class);

    $response = $this->get(route($routeName));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    'home' => ['home', 'welcome'],
    'projects' => ['projects', 'portfolio/projects'],
    'speaks' => ['speaks', 'portfolio/speaks'],
    'blog' => ['blog', 'portfolio/blog'],
]);

test('home shows up to three published blog posts in the blog order', function () {
    $this->freezeTime();
    $posts = BlogPost::factory()->count(4)->sequence(
        ['sort_order' => 3],
        ['sort_order' => 1],
        ['sort_order' => 2],
        ['sort_order' => 0],
    )->create();
    BlogPost::factory()->create(['is_published' => false, 'sort_order' => -1]);
    BlogPost::factory()->create(['published_at' => now()->addDay(), 'sort_order' => -1]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('welcome')
            ->has('posts', 3)
            ->where('posts.0.id', $posts[3]->slug)
            ->where('posts.1.id', $posts[1]->slug)
            ->where('posts.2.id', $posts[2]->slug));
});

test('home is available without published blog posts', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('welcome')
            ->has('posts', 0));
});

test('visitors are redirected to the resume folder on Google Drive', function () {
    PortfolioProfile::factory()->create(['resume_url' => 'https://example.com/resume']);

    $response = $this->get(route('resume'));

    $response->assertRedirect('https://example.com/resume');
});

test('Inertia visits navigate externally to the resume folder', function () {
    PortfolioProfile::factory()->create(['resume_url' => 'https://example.com/resume']);
    $version = app(HandleInertiaRequests::class)->version(request());

    $response = $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $version,
    ])->get(route('resume'));

    $response->assertConflict()
        ->assertHeader('X-Inertia-Location', 'https://example.com/resume');
});
