<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ValidationController;
use App\Http\Controllers\Api\V1\InstalmentController;
use App\Http\Controllers\Api\V1\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        
        // Validation routes
        Route::post('/validation', [ValidationController::class, 'store']);
        Route::get('/validations', [ValidationController::class, 'index']);
        
        // Instalment routes
        Route::get('/instalment_cars', [InstalmentController::class, 'index']);
        Route::get('/instalment_cars/{id}', [InstalmentController::class, 'show']);
        
        // Application routes
        Route::post('/applications', [ApplicationController::class, 'store']);
    });
});
