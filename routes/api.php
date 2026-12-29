<?php

use App\Http\Controllers\Api\V1\BlogPostController;
use App\Http\Controllers\Api\V1\ExperienceController;
use App\Http\Controllers\Api\V1\PortfolioProfileController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\TalkController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->middleware('throttle:120,1')->group(function (): void {
    Route::get('profile', [PortfolioProfileController::class, 'show'])->name('profile.show');
    Route::apiResource('experiences', ExperienceController::class)->only(['index', 'show']);
    Route::apiResource('projects', ProjectController::class)->only(['index', 'show']);
    Route::apiResource('posts', BlogPostController::class)->only(['index', 'show']);
    Route::apiResource('talks', TalkController::class)->only(['index', 'show']);
});
