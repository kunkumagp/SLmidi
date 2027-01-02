<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\BulkMidiImportController;
use App\Http\Controllers\Admin\Catalogue\ArtistController as AdminArtistController;
use App\Http\Controllers\Admin\Catalogue\CategoryController;
use App\Http\Controllers\Admin\Catalogue\LyricController as AdminLyricController;
use App\Http\Controllers\Admin\Catalogue\MusicController as AdminMusicController;
use App\Http\Controllers\Downloads\DownloadController;
use App\Http\Controllers\PublicSite\ArtistController as PublicArtistController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\LyricController as PublicLyricController;
use App\Http\Controllers\PublicSite\MusicController as PublicMusicController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/music', [PublicMusicController::class, 'index'])->name('music.index');
Route::get('/genres', [PublicMusicController::class, 'genres'])->name('genres.index');
Route::get('/genres/{category:slug}', [PublicMusicController::class, 'genre'])->name('genres.show');
Route::get('/artists', [PublicArtistController::class, 'index'])->name('artists.index');
Route::get('/artists/{artist:slug}', [PublicArtistController::class, 'show'])->name('artists.show');
Route::get('/lyrics', [PublicLyricController::class, 'index'])->name('lyrics.index');
Route::get('/lyrics/{lyric:slug}', [PublicLyricController::class, 'show'])->name('lyrics.show');
Route::get('/about', fn () => view('public.about'))->name('about');
Route::get('/contact', fn () => view('public.contact'))->name('contact');
Route::get('/music/{music:slug}/download', DownloadController::class)->middleware('throttle:'.config('slmidi.download_rate_limit').',1')->name('music.download');
Route::get('/music/{slug}', [PublicMusicController::class, 'show'])->name('music.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('music', AdminMusicController::class)->except('show');
        Route::resource('artists', AdminArtistController::class)->except('show');
        Route::resource('lyrics', AdminLyricController::class)->except('show');
        Route::get('/bulk-midi-import', [BulkMidiImportController::class, 'index'])->name('bulk-import.index');
        Route::post('/bulk-midi-import/scan', [BulkMidiImportController::class, 'scan'])->name('bulk-import.scan');
        Route::post('/bulk-midi-import/import', [BulkMidiImportController::class, 'import'])->name('bulk-import.import');
    });
});
Route::fallback(fn () => response()->view('errors.404',[],404));
