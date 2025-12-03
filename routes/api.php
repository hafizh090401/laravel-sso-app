<?php

use App\Http\Controllers\Api\V1\AdminController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\SocialAuthController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

// API Routes

Route::prefix('v1')->group(function () {
    // Authentication Routes
    Route::prefix('auth')->group(function () {
        // Custom SSO (username/password)
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);

        // Social SSO (token-based for API clients)
        Route::post('/google', [SocialAuthController::class, 'handleGoogleCallback']);
        Route::post('/facebook', [SocialAuthController::class, 'handleFacebookCallback']);

        // Social SSO (redirect-based for web frontend)
        Route::get('/google/redirect', [SocialAuthController::class, 'redirectToGoogle']);
        Route::get('/google/callback', [SocialAuthController::class, 'googleCallback']);
        Route::get('/facebook/redirect', [SocialAuthController::class, 'redirectToFacebook']);
        Route::get('/facebook/callback', [SocialAuthController::class, 'facebookCallback']);

        // Token management (requires authentication)
        Route::middleware('auth:api')->group(function () {
            Route::post('/token/refresh', [AuthController::class, 'refresh']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    // User Routes (Authenticated)
    Route::middleware('auth:api')->prefix('users')->group(function () {
        Route::get('/profile', [UserController::class, 'profile']);
        Route::put('/profile', [UserController::class, 'updateProfile']);
    });

    // Admin Routes (Authenticated + Admin)
    Route::middleware(['auth:api', 'admin'])->prefix('admin')->group(function () {
        Route::get('/users', [AdminController::class, 'users']);
        Route::get('/users/{user}', [AdminController::class, 'show']);
        Route::put('/users/{user}', [AdminController::class, 'update']);
        Route::delete('/users/{user}', [AdminController::class, 'destroy']);
    });
});
