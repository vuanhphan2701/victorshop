<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Client\JobCategoryController;
use App\Http\Controllers\Client\JobPostController;
use App\Http\Controllers\Client\JobApplicationController;
use App\Http\Controllers\Client\NotificationController;

/*
|--------------------------------------------------------------------------
| Client Portal API Routes
|--------------------------------------------------------------------------
| Public routes and user-authenticated routes for the job portal frontend.
| All routes here are prefixed with /api/ via bootstrap/app.php
*/

// --- Client Authentication (Public) ---
Route::prefix('auth')->group(function () {
    Route::post('/register',             [AuthController::class, 'register']);
    Route::post('/login',                [AuthController::class, 'login']);
    Route::post('/refresh',              [AuthController::class, 'refresh']);
    Route::post('/verify-otp',           [AuthController::class, 'verifyOtp']);
    Route::post('/resend-verification',  [AuthController::class, 'resendVerification']);
    Route::post('/forgot-password',      [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password',       [AuthController::class, 'resetPassword']);
});

// --- Job Listings (Public) ---
Route::get('/job-categories',          [JobCategoryController::class, 'index']);
Route::get('/job-posts',               [JobPostController::class, 'index']);
Route::get('/job-posts/{identifier}',  [JobPostController::class, 'show']);

// --- Protected Client Routes (require user JWT) ---
Route::middleware('jwt.custom')->group(function () {

    // User profile management
    Route::prefix('auth')->group(function () {
        Route::get('/me',                       [AuthController::class, 'me']);
        Route::get('/me/identity-card/{side}',  [AuthController::class, 'getIdentityCard']);
        Route::post('/logout',                  [AuthController::class, 'logout']);
        Route::put('/profile',          [AuthController::class, 'updateProfile']);
        Route::post('/profile',         [AuthController::class, 'updateProfile']);
        Route::put('/change-password',  [AuthController::class, 'changePassword']);
    });

    // Public user profiles
    Route::get('/users/{id}/profile',  [AuthController::class, 'getPublicProfile']);

    // Job Applications
    Route::post('/job-applications',              [JobApplicationController::class, 'apply']);
    Route::get('/job-applications',               [JobApplicationController::class, 'index']);
    Route::put('/job-applications/{id}/status',   [JobApplicationController::class, 'updateStatus']);
    Route::delete('/job-applications/{id}',        [JobApplicationController::class, 'cancel']);

    // Employer applications queries
    Route::get('/employer/applications',          [JobApplicationController::class, 'employerApplications']);
    Route::get('/employer/applications/{jobId}',   [JobApplicationController::class, 'employerJobApplications']);

    // Job Posts Management
    Route::post('/job-posts',                     [JobPostController::class, 'store']);
    Route::put('/job-posts/{id}',                 [JobPostController::class, 'update']);
    Route::patch('/job-posts/{id}/status',        [JobPostController::class, 'updateStatus']);
    Route::delete('/job-posts/{id}',              [JobPostController::class, 'destroy']);

    // Notifications
    Route::get('/notifications',              [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read',   [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all',    [NotificationController::class, 'markAllAsRead']);
});
