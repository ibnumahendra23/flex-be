<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\CompanyController;
use App\Http\Controllers\Dashboard\PackageController;
use App\Http\Controllers\Dashboard\PaymentController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\SubscriptionController;
use App\Http\Controllers\LeadController;

Route::apiResource('package', PackageController::class)->only(['index', 'show']);

Route::middleware(['api', 'auth:sanctum', 'localize'])->group(function () {
    Route::middleware(['verified'])->group(function () {
        Route::apiResource('company', CompanyController::class)->only(['index', 'show', 'store', 'update', 'destroy']);
        Route::apiResource('projects', ProjectController::class);

        Route::prefix('setting')->group(function () {
            Route::post('/team', [SettingController::class, 'storeTeam']);
            Route::get('/team', [SettingController::class, 'indexTeam']);
            Route::get('/team/{data}', [SettingController::class, 'showTeam']);
            Route::put('/team/{data}', [SettingController::class, 'updateTeam']);
            Route::delete('/team/{data}', [SettingController::class, 'destroyTeam']);
        });
    });

    // All Routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::delete('/', [ProfileController::class, 'destroy']);

        Route::post('/email', [ProfileController::class, 'requestEmail']);
        Route::put('/email', [ProfileController::class, 'verifyEmail']);
    });

    Route::prefix('setting')->group(function () {
        Route::post('/intent', [SettingController::class, 'createIntent']);
        Route::put('/package', [SettingController::class, 'updatePackage']);
        Route::put('/payment', [SettingController::class, 'updatePayment']);
        Route::post('/trial', [SettingController::class, 'createTrial']);

        Route::post('/company', [SettingController::class, 'setupCompany']);
        Route::get('/company', [SettingController::class, 'showCompany']);
        Route::put('/company', [SettingController::class, 'updateCompany']);
        Route::delete('/company', [SettingController::class, 'destroyCompany']);

        // Invite Employee
        Route::prefix('/company/employee')->group(function () {
            Route::post('/invite', [SettingController::class, 'inviteEmployee']);
            Route::post('/accept', [SettingController::class, 'acceptEmployeeInvitation']);
            Route::post('/reject', [SettingController::class, 'rejectEmployeeInvitation']);
            Route::post('/resend', [SettingController::class, 'resendEmployeeInvitation']);
            Route::delete('/cancel', [SettingController::class, 'cancelEmployeeInvitation']);
        });
    });

    Route::apiResource('subscription', SubscriptionController::class)
        ->only(['index', 'show']);

    Route::apiResource('lead', LeadController::class)
        ->only(['index', 'show', 'store', 'update'])
        ->parameters(['lead' => 'data']);
    Route::delete('/lead', [LeadController::class, 'destroy']);
});


// Include auth routes
require __DIR__ . '/auth.php';
