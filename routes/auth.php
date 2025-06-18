<?php

use App\Http\Controllers\Auth\AuthController;
// use App\Http\Controllers\Auth\PrivateController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    // Auth routes
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register/employee', [AuthController::class, 'checkInvitationToken']);
    Route::post('/register/employee', [AuthController::class, 'registerEmployee']);
    
    // Email Verification Routes
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::delete('/logout', [AuthController::class, 'logout']);
    });

    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        // Maintenance routes
        // Route::post('/maintenance/up', [MaintenanceController::class, 'postUp']);
        // Route::post('/maintenance/down', [MaintenanceController::class, 'postDown']);

        // Route::put('/user/devices/{uuid}', [PrivateController::class, 'putUserDevice']);
        // Route::post('/logout/all', [PrivateController::class, 'postLogoutAll']);
        // Route::post('/password/change', [PrivateController::class, 'postPasswordChange']);
    });
});
