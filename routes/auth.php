<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PrivateController;
use App\Http\Controllers\Auth\PublicController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    // Authentication Routes
    // Route::middleware('guest')->group(function () {
    //     Route::post('/register', [AuthController::class, 'register'])
    //         ->name('register');

    //     Route::post('/login', [AuthController::class, 'login'])
    //         ->middleware('verified')
    //         ->name('login');

    //     Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
    //         ->name('password.email');

    //     Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    //         ->name('password.store');
    // });

    // Auth routes
    Route::post('/login', [PublicController::class, 'postLogin']);
    Route::post('/register', [PublicController::class, 'postRegister']);
    Route::post('/password/reset/request', [PublicController::class, 'postPasswordResetRequest']);
    Route::post('/password/reset/submit', [PublicController::class, 'postPasswordResetSubmit']);


    // Email Verification Routes
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/email/verification', [PrivateController::class, 'getEmailVerification']);
        Route::post('/email/verification', [PrivateController::class, 'postEmailVerification']);
    });

    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        // Maintenance routes
        // Route::post('/maintenance/up', [MaintenanceController::class, 'postUp']);
        // Route::post('/maintenance/down', [MaintenanceController::class, 'postDown']);

        // Auth routes
        Route::get('/user', [PrivateController::class, 'getUser']);
        Route::patch('/user', [PrivateController::class, 'patchUser']);
        Route::put('/user/devices/{uuid}', [PrivateController::class, 'putUserDevice']);
        Route::delete('/logout', [PrivateController::class, 'postLogout']);
        Route::post('/logout/all', [PrivateController::class, 'postLogoutAll']);
        Route::post('/password/change', [PrivateController::class, 'postPasswordChange']);
    });

    // Email Verification Routes
    // Route::middleware(['auth', 'throttle:6,1'])->group(function () {
    //     Route::get('/verify-email/{id}/{hash}', function (EmailVerificationRequest $request) {
    //         $request->fulfill();

    //         return redirect(config('app.frontend_url') . '/verified?token=' . $request->user()->currentAccessToken()->plainTextToken);
    //     })->middleware(['auth:sanctum', 'signed'])
    //         ->name('verification.verify');

    //     Route::post('/email/verification-notification', [AuthController::class, 'emailVerifyNotification'])
    //         ->name('verification.send');
    // });

    // // Protected Routes
    // Route::middleware('auth:sanctum')->group(function () {
    //     Route::post('/logout', [AuthController::class, 'logout'])
    //         ->name('logout');
    // });
});
