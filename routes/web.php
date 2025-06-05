<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Frontend route from env
    return redirect(config('app.frontend_url', 'https://example.com'));
});

require __DIR__ . '/auth.php';
