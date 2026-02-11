<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobController;
use App\Http\Controllers\Api\JobApplicationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// API version prefix
Route::prefix('v1')->group(function () {

    // Public routes (no authentication required)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Public job routes - anyone can browse jobs
    Route::get('/jobs', [JobController::class, 'index']);
    Route::get('/jobs/{job_id}', [JobController::class, 'show']);
    Route::post('/jobs/{job_id}/apply', [JobApplicationController::class, 'apply']);

    // Protected routes (authentication required)
    Route::middleware('auth:sanctum')->group(function () {

        // User routes
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Business job management routes
        Route::get('/my/jobs', [JobController::class, 'myJobs']);
        Route::post('/my/jobs', [JobController::class, 'store']);
        Route::patch('/my/jobs/{job_id}', [JobController::class, 'update']);
        Route::delete('/my/jobs/{job_id}', [JobController::class, 'destroy']);

        // Job applications (for business owners)
        Route::get('/my/jobs/{job_id}/applications', [JobApplicationController::class, 'getApplications']);
    });
});
