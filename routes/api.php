<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;

// NOTE: routes/api.php is automatically loaded with the "api" prefix
// by Laravel's RouteServiceProvider. Do NOT add another 'api' prefix
// here or your endpoints will be available at /api/api/...

// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh', [AuthController::class, 'refresh']);

// Protected routes (require JWT via auth:api guard)
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Post CRUD API
    Route::apiResource('posts', PostController::class);
});
