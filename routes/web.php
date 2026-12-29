<?php

use App\Http\Controllers\Api\V1\BlogPostController;
use App\Http\Controllers\Api\V1\ExperienceController;
use App\Http\Controllers\Api\V1\MediaController;
use App\Http\Controllers\Api\V1\PortfolioProfileController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\TalkController;
use App\Http\Controllers\PortfolioPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioPageController::class, 'home'])->name('home');
Route::get('/projects', [PortfolioPageController::class, 'projects'])->name('projects');
Route::get('/speaks', [PortfolioPageController::class, 'talks'])->name('speaks');
Route::get('/blog', [PortfolioPageController::class, 'blog'])->name('blog');
Route::get('/resume', [PortfolioPageController::class, 'resume'])->name('resume');

Route::prefix('api/v1/admin')->name('api.v1.admin.')->middleware(['auth', 'verified', 'can:manage-portfolio', 'throttle:60,1'])->group(function (): void {
    Route::post('media', MediaController::class)->name('media.store');
    Route::get('profile', [PortfolioProfileController::class, 'adminShow'])->name('profile.show');
    Route::match(['put', 'patch'], 'profile', [PortfolioProfileController::class, 'update'])->name('profile.update');
    Route::get('experiences', [ExperienceController::class, 'adminIndex'])->name('experiences.index');
    Route::get('experiences/{experience}', [ExperienceController::class, 'adminShow'])->name('experiences.show');
    Route::apiResource('experiences', ExperienceController::class)->only(['store', 'update', 'destroy']);
    Route::get('projects', [ProjectController::class, 'adminIndex'])->name('projects.index');
    Route::get('projects/{project}', [ProjectController::class, 'adminShow'])->name('projects.show');
    Route::apiResource('projects', ProjectController::class)->only(['store', 'update', 'destroy']);
    Route::get('posts', [BlogPostController::class, 'adminIndex'])->name('posts.index');
    Route::get('posts/{post}', [BlogPostController::class, 'adminShow'])->name('posts.show');
    Route::apiResource('posts', BlogPostController::class)->only(['store', 'update', 'destroy']);
    Route::get('talks', [TalkController::class, 'adminIndex'])->name('talks.index');
    Route::get('talks/{talk}', [TalkController::class, 'adminShow'])->name('talks.show');
    Route::apiResource('talks', TalkController::class)->only(['store', 'update', 'destroy']);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
