<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::middleware(['api', 'auth:sanctum', 'localize'])->group(function () {
    Route::apiResource('projects', ProjectController::class);
});


// Include auth routes
require __DIR__ . '/auth.php';
