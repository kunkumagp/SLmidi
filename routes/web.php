<?php
use App\Http\Controllers\Admin\Auth\LoginController;
use Illuminate\Support\Facades\Route;
Route::view('/','public.home')->name('home');
Route::prefix('admin')->name('admin.')->group(function () {
 Route::get('/login',[LoginController::class,'create'])->name('login');
 Route::post('/login',[LoginController::class,'store'])->name('login.store');
 Route::middleware(['auth','admin'])->group(function () {
  Route::view('/','admin.dashboard')->name('dashboard');
  Route::post('/logout',[LoginController::class,'destroy'])->name('logout');
 });
});
Route::fallback(function () { return response()->view('errors.404',[],404); });
