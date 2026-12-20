<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreatorMediaController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC ROUTES ====================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);

// ==================== PROTECTED ROUTES (JWT REQUIRED) ====================
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // Koleksi pribadi pengguna yang sedang login
    Route::get('/collection', [MediaController::class, 'myCollection']);
    Route::post('/collection', [MediaController::class, 'addToCollection']);
    Route::delete('/collection/{media}', [MediaController::class, 'removeFromCollection']);

    // ==================== CREATOR STUDIO (CREATOR ROLE ONLY) ====================
    Route::middleware('role:creator')->prefix('creator')->group(function () {
        Route::apiResource('media', CreatorMediaController::class)->parameters([
            'media' => 'media',
        ]);
    });
});
