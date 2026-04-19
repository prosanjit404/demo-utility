<?php

namespace Kafi\DemoUtility;

use Illuminate\Support\ServiceProvider;

class DemoUtilityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/demo-utility.php', 'demo-utility');

        $this->app->singleton('demo-utility', function () {
            return new DemoUtility();
        });
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'demo-utility');

        $this->publishes([
            __DIR__ . '/../config/demo-utility.php' => config_path('demo-utility.php'),
        ], 'demo-utility-config');

        $this->publishesMigrations([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
        ], 'demo-utility-migrations');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/demo-utility'),
        ], 'demo-utility-views');
    }
}