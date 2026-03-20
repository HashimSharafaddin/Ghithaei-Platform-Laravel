<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{



    public function register(): void
    {
        // Load helper functions
        if (file_exists(app_path('Helpers/helpers.php'))) {
            require_once app_path('Helpers/helpers.php');
        }


    }


    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
