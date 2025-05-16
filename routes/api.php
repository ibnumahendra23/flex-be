<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\CompanyController;
use App\Http\Controllers\Dashboard\PackageController;
use App\Http\Controllers\Dashboard\PaymentController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\SubscriptionController;
use App\Http\Controllers\LeadController;

Route::apiResource('package', PackageController::class)
    ->only(['index', 'show']);

Route::middleware(['api', 'auth:sanctum', 'localize'])->group(function () {
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::delete('/', [ProfileController::class, 'destroy']);

        Route::post('/email', [ProfileController::class, 'requestEmail']);
        Route::put('/email', [ProfileController::class, 'verifyEmail']);

        Route::post('/intent', [ProfileController::class, 'createIntent']);
        Route::post('/trial', [ProfileController::class, 'createTrial']);
        Route::put('/package', [ProfileController::class, 'updatePackage']);
        Route::put('/payment', [ProfileController::class, 'updatePayment']);

        Route::post('/company', [ProfileController::class, 'createCompany']);
        Route::get('/company', [ProfileController::class, 'showCompany']);
        Route::post('/company', [ProfileController::class, 'updateCompany']);
        Route::delete('/company', [ProfileController::class, 'destroyCompany']);

        Route::post('/team', [ProfileController::class, 'storeTeam']);
        Route::get('/team', [ProfileController::class, 'indexTeam']);
        Route::get('/team/{data}', [ProfileController::class, 'showTeam']);
        Route::put('/team/{data}', [ProfileController::class, 'updateTeam']);
        Route::delete('/team/{data}', [ProfileController::class, 'destroyTeam']);
    });

    Route::apiResource('subscription', SubscriptionController::class)
        ->only(['index', 'show']);

    Route::apiResource('lead', LeadController::class)
        ->only(['index', 'show', 'store', 'update'])
        ->parameters(['lead' => 'data']);
    Route::delete('/lead', [LeadController::class, 'destroy']);


    // Route::post('/payment/setup-intent', [PaymentController::class, 'setupStripeIntent']);
    // Route::post('/payment/add-payment-method', [PaymentController::class, 'addPaymentMethod']);
    // Route::post('/payment/webhook', [PaymentController::class, 'handleWebhook']);


    Route::middleware(['verified'])->group(function () {
        Route::apiResource('company', CompanyController::class)
            ->only(['index', 'show', 'store', 'update', 'destroy']);
        Route::apiResource('projects', ProjectController::class);
    });
});


// Include auth routes
require __DIR__ . '/auth.php';
