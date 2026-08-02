<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        try {
            DB::select('select 1');

            return response()->json([
                'status' => 'ok',
                'service' => 'ballpark-log-api',
                'api_version' => 'v1',
                'checks' => [
                    'database' => 'ok',
                ],
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'status' => 'degraded',
                'service' => 'ballpark-log-api',
                'api_version' => 'v1',
                'checks' => [
                    'database' => 'error',
                ],
            ], 503);
        }
    }
}
