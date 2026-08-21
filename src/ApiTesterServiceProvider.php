<?php

namespace Euginepj\ApiTester;

use Illuminate\Support\ServiceProvider;

class ApiTesterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        ->mergeConfigFrom(
            __DIR__ . '/../config/api-tester.php', 'api-tester'
        );
    }

    public function boot(): void
    {
        if (->app->runningInConsole()) {
            ->publishes([
                __DIR__ . '/../config/api-tester.php' => config_path('api-tester.php'),
            ], 'api-tester-config');

            ->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/api-tester'),
            ], 'api-tester-views');
        }

        ->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        ->loadViewsFrom(__DIR__ . '/../resources/views', 'api-tester');
    }
}
