<?php

namespace Tests\Feature;

use App\Services\HealthCheckService;
use Mockery\MockInterface;
use Tests\TestCase;

class HealthControllerTest extends TestCase
{
    public function test_health_endpoint_returns_api_and_database_status(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'service' => 'ballpark-log-api',
                'api_version' => 'v1',
                'checks' => [
                    'database' => 'ok',
                ],
            ]);
    }

    public function test_health_endpoint_returns_degraded_when_database_check_fails(): void
    {
        $this->mock(HealthCheckService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('databaseStatus')
                ->once()
                ->andReturn('error');
        });

        $response = $this->getJson('/api/v1/health');

        $response
            ->assertStatus(503)
            ->assertJson([
                'status' => 'degraded',
                'service' => 'ballpark-log-api',
                'api_version' => 'v1',
                'checks' => [
                    'database' => 'error',
                ],
            ]);
    }
}
