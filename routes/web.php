<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Frontend route from env
    return redirect(config('app.frontend_url', 'https://example.com'));
});

// Mock up email views for testing
Route::get('/welcome-user-email', function () {
    $user = \App\Models\User::first();
    return new \App\Mail\Auth\WelcomeUser($user);
});

require __DIR__ . '/auth.php';

Route::get('/pdf', function () {
    return view('pdf.quotation');
});
