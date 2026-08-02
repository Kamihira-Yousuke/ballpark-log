<?php

namespace Tests\Feature;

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
}
