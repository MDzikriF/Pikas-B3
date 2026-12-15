<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\PythonDetectionService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $isVercel = ($_ENV['VERCEL'] ?? $_SERVER['VERCEL'] ?? getenv('VERCEL') ?: '') === '1';
        if ($isVercel || $this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
