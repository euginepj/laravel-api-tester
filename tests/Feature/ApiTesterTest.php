<?php

namespace Euginepj\ApiTester\Tests\Feature;

use Euginepj\ApiTester\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ApiTesterTest extends TestCase
{
    #[Test]
    public function test_api_tester_route_is_accessible_in_local_environment(): void
    {
        $this->app['env'] = 'local';

        $response = $this->get('/api-tester');

        $response->assertStatus(200);
    }

    #[Test]
    public function test_api_tester_route_returns_404_outside_local_environment(): void
    {
        $this->app['env'] = 'production';

        $response = $this->get('/api-tester');

        $response->assertStatus(404);
    }

    #[Test]
    public function test_api_tester_uses_configured_api_prefix(): void
    {
        $this->app['env'] = 'local';
        $this->app['config']->set('api-tester.api_prefix', '/api/v2');

        $response = $this->get('/api-tester');

        $response->assertStatus(200);
        $response->assertSee('\/api\/v2', false);
    }
}
