<?php

use App\Http\Controllers\Dashboard\CompanyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\ProfileController;

Route::middleware(['api', 'auth:sanctum', 'localize'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::get('/profile/email/request', [ProfileController::class, 'requestEmailVerification']);
    Route::put('/profile/email/verify', [ProfileController::class, 'verifyEmailVerification']);
    Route::post('/profile/credit-card', [ProfileController::class, 'creditCard']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);


    Route::apiResource('company', CompanyController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy']);

    Route::middleware(['verified'])->group(function () {
        Route::apiResource('projects', ProjectController::class);
    });
});


// Include auth routes
require __DIR__ . '/auth.php';
