<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Package Enablement
    |--------------------------------------------------------------------------
    |
    | Controls whether the API Tester route interface is accessible.
    | By default, it is enabled only in local development environment.
    |
    */
    'enabled' => env('API_TESTER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Route Prefix
    |--------------------------------------------------------------------------
    |
    | The URL prefix where the API tester interface will be accessible.
    | E.g., /api-tester or /test-mobile
    |
    */
    'route_prefix' => env('API_TESTER_ROUTE_PREFIX', 'api-tester'),

    /*
    |--------------------------------------------------------------------------
    | Target API Prefix
    |--------------------------------------------------------------------------
    |
    | Default prefix prepended to relative endpoints in the console presets
    | and new console cards. E.g., /api/v1 or /api
    |
    */
    'api_prefix' => env('API_TESTER_PREFIX', '/api/v1'),

    /*
    |--------------------------------------------------------------------------
    | Middleware Stack
    |--------------------------------------------------------------------------
    |
    | Middleware applied to the API tester routes.
    |
    */
    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Default Console Request Presets
    |--------------------------------------------------------------------------
    |
    | Initial pre-populated API requests loaded into the runner console.
    |
    */
    'default_requests' => [
        [
            'name' => 'Login (Sanctum Auth)',
            'method' => 'POST',
            'endpoint' => '/auth/login',
            'headers' => json_encode(['Accept' => 'application/json'], JSON_PRETTY_PRINT),
            'body' => json_encode(['email' => 'admin@example.com', 'password' => 'password123'], JSON_PRETTY_PRINT),
        ],
        [
            'name' => 'Get User Profile',
            'method' => 'GET',
            'endpoint' => '/user',
            'headers' => json_encode(['Accept' => 'application/json'], JSON_PRETTY_PRINT),
            'body' => '{}',
        ],
    ],
];
