<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
