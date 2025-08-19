<?php

namespace YourVendor\TourismApi;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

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
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'tourism-api');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/tourism-api.php' => config_path('tourism-api.php'),
                __DIR__.'/../database/migrations' => database_path('migrations'),
                __DIR__.'/../resources/views' => resource_path('views/vendor/tourism-api'),
            ], 'tourism-api');
        }
    }
}
