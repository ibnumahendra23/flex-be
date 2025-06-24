<?php

namespace App\Providers;

use App\Models\Lead;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Route::bind('lead', function ($value) {
            return Lead::where('id', $value)->firstOrFail();
        });
    }
}
