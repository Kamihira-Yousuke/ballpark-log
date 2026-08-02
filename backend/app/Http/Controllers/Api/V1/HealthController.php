<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\HealthCheckService;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function __invoke(HealthCheckService $healthCheckService): JsonResponse
    {
        $databaseStatus = $healthCheckService->databaseStatus();
        $isHealthy = $databaseStatus === 'ok';

        return response()->json([
            'status' => $isHealthy ? 'ok' : 'degraded',
            'service' => 'ballpark-log-api',
            'api_version' => 'v1',
            'checks' => [
                'database' => $databaseStatus,
            ],
        ], $isHealthy ? 200 : 503);
    }
}
