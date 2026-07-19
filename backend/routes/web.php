<?php

use App\Http\Controllers\Auth\GoogleCallbackController;
use App\Http\Controllers\Auth\GoogleRedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/auth/google', GoogleRedirectController::class)
    ->middleware('throttle:google-auth')
    ->name('auth.google.redirect');
Route::get('/auth/google/callback', GoogleCallbackController::class)
    ->middleware('throttle:google-auth')
    ->name('auth.google.callback');

Route::get('/', function () {
    return view('welcome');
});
