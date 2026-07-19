<?php

use App\Http\Controllers\Auth\GoogleAccountCancellationController;
use App\Http\Controllers\Auth\GoogleAccountConfirmationController;
use App\Http\Controllers\Auth\GoogleConfirmationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\WorkspaceIndexController;
use App\Http\Controllers\WorkspaceStoreController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn (): array => ['status' => 'ok']);

Route::post('/login', LoginController::class)->middleware('throttle:5,1');
Route::post('/register', RegisterController::class)->middleware('throttle:5,1');
Route::get('/auth/google/confirmation', GoogleConfirmationController::class)->middleware('throttle:google-confirmation');
Route::post('/auth/google/confirmation', GoogleAccountConfirmationController::class)->middleware('throttle:google-confirmation');
Route::post('/auth/google/confirmation/cancel', GoogleAccountCancellationController::class)->middleware('throttle:google-confirmation');
Route::get('/workspaces', WorkspaceIndexController::class)->middleware('auth:sanctum');
Route::post('/workspaces', WorkspaceStoreController::class)->middleware('auth:sanctum');

Route::get('/user', function (Request $request): JsonResponse {
    return response()->json($request->user()->only(['name', 'email']));
})->middleware('auth:sanctum');

Route::post('/logout', function (Request $request): Response {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    Auth::forgetGuards();

    return response()->noContent();
})->middleware('auth:sanctum');
