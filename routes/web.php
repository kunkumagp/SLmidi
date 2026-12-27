<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Catalogue\CategoryController;
use App\Http\Controllers\Admin\Catalogue\MusicController;
use App\Http\Controllers\Downloads\DownloadController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');

Route::get('/music/{music:slug}/download', DownloadController::class)
    ->middleware('throttle:'.config('slmidi.download_rate_limit').',1')
    ->name('music.download');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('music', MusicController::class)->except('show');
    });
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
