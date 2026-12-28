<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Catalogue\CategoryController;
use App\Http\Controllers\Admin\Catalogue\MusicController as AdminMusicController;
use App\Http\Controllers\Downloads\DownloadController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\MusicController as PublicMusicController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/music', [PublicMusicController::class, 'index'])->name('music.index');
Route::get('/artists', [PublicMusicController::class, 'artists'])->name('artists.index');
Route::view('/lyrics', 'public.lyrics')->name('lyrics.index');
Route::view('/about', 'public.about')->name('about');
Route::view('/contact', 'public.contact')->name('contact');
Route::get('/music/{music:slug}/download', DownloadController::class)
    ->middleware('throttle:'.config('slmidi.download_rate_limit').',1')
    ->name('music.download');
Route::get('/music/{slug}', [PublicMusicController::class, 'show'])->name('music.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('music', AdminMusicController::class)->except('show');
    });
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
