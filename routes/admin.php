<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminJobCategoryController;
use App\Http\Controllers\Admin\AdminJobPostController;
use App\Http\Controllers\Admin\AdminJobApplicationController;

/*
|--------------------------------------------------------------------------
| Admin API Routes
|--------------------------------------------------------------------------
| All routes here are prefixed with /api/admin/ via bootstrap/app.php
| Protected routes require the 'admin' JWT guard.
*/

// --- Admin Authentication (Public) ---
Route::post('/login',         [AdminAuthController::class, 'login']);
Route::post('/refresh-token', [AdminAuthController::class, 'refreshToken']);

// --- Admin Protected Routes (require admin JWT) ---
Route::middleware('auth:admin')->group(function () {

    // Session management
    Route::get('/me',                    [AdminAuthController::class, 'me']);
    Route::post('/logout',               [AdminAuthController::class, 'logout']);
    Route::post('/logout-all',           [AdminAuthController::class, 'logoutAll']);
    Route::get('/sessions',              [AdminAuthController::class, 'getSessions']);
    Route::delete('/sessions/{id}',      [AdminAuthController::class, 'revokeSession']);

    // Job Categories (full CRUD)
    Route::apiResource('job-categories', AdminJobCategoryController::class);

    // Job Posts (full CRUD)
    Route::apiResource('job-posts', AdminJobPostController::class);

    // Job Applications management
    Route::get('/job-applications',               [AdminJobApplicationController::class, 'index']);
    Route::put('/job-applications/{id}/status',   [AdminJobApplicationController::class, 'updateStatus']);

    // User management
    Route::prefix('users')->group(function () {
        Route::get('/',                      [AdminUserController::class, 'index']);
        Route::get('/{id}',                  [AdminUserController::class, 'show']);
        Route::get('/{id}/identity-card/{side}', [AdminUserController::class, 'getIdentityCard']);
        Route::post('/{id}/status',          [AdminUserController::class, 'updateStatus']);
        Route::post('/{id}/verify-kyc',      [AdminUserController::class, 'verifyKYC']);
        Route::post('/{id}/reset-password',  [AdminUserController::class, 'resetPassword']);
        Route::get('/{id}/activity',         [AdminUserController::class, 'getActivityLogs']);
    });
});
