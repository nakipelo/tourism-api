<?php

namespace Nakipelo\TourismApi;

use Illuminate\Support\ServiceProvider;

class TourismApiServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/tourism-api.php', 'tourism-api'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/tourism-api.php' => config_path('tourism-api.php'),
            ], 'tourism-api');
        }
    }
}
