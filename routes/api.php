<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\ProfileController;

Route::middleware(['api', 'auth:sanctum', 'localize', 'verified'])->group(function () {
    Route::apiResource('projects', ProjectController::class);

    // profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);
});


// Include auth routes
require __DIR__ . '/auth.php';
