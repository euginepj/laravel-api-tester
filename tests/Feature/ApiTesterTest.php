<?php

namespace Euginepj\ApiTester\Tests\Feature;

use Orchestra\Testbench\TestCase;
use Euginepj\ApiTester\ApiTesterServiceProvider;

class ApiTesterTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [
            ApiTesterServiceProvider::class,
        ];
    }

    public function test_api_tester_route_is_accessible_in_local_environment()
    {
        $this->app['env'] = 'local';

        $response = $this->get('/api-tester');

        $response->assertStatus(200);
    }

    public function test_api_tester_route_returns_404_outside_local_environment()
    {
        $this->app['env'] = 'production';

        $response = $this->get('/api-tester');

        $response->assertStatus(404);
    }
}
