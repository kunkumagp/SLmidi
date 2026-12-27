<?php

use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\MusicController;
use App\Http\Middleware\ForceJsonResponse;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware([ForceJsonResponse::class, 'throttle:60,1'])->group(function (): void {
    Route::get('/music', [MusicController::class, 'index'])->name('api.v1.music.index');
    Route::get('/music/{slug}', [MusicController::class, 'show'])->name('api.v1.music.show');
    Route::get('/categories', [CategoryController::class, 'index'])->name('api.v1.categories.index');
    Route::get('/search', [MusicController::class, 'search'])->name('api.v1.search');
});
