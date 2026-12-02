<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }


    /**
     * Bootstrap any application services.
     */
    // 22
    public function boot(): void
    {
        Route::pattern('slug', '[a-zA-Z0-9_-]+');
        Route::pattern('id', '[0-9]+');
    }
}
