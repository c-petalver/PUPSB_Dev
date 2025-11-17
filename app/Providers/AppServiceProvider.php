<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Statistic;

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
    public function boot(): void
    {
        // Load management routes
        $this->loadRoutesFrom(base_path('routes/management.php'));

        // Remove stats composer since statistics and upload_file tables are not used anymore
    }
}
