<?php

namespace Euginepj\ApiTester;

use Illuminate\Support\ServiceProvider;

class ApiTesterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/api-tester.php', 'api-tester'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/api-tester.php' => config_path('api-tester.php'),
            ], 'api-tester-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/api-tester'),
            ], 'api-tester-views');
        }

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'api-tester');

        \Illuminate\Support\Facades\Blade::anonymousComponentPath(__DIR__ . '/../resources/views', 'api-tester');
    }
}

