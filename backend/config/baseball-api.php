<?php

return [
    'driver' => env('BASEBALL_API_DRIVER', 'http'),
    'base_url' => env('BASEBALL_API_BASE_URL', 'https://example.com/baseball-api'),
    'api_key' => env('BASEBALL_API_KEY'),
    'api_key_header' => env('BASEBALL_API_KEY_HEADER', 'X-API-Key'),
    'timeout' => (int) env('BASEBALL_API_TIMEOUT', 10),
    'retry' => [
        'times' => (int) env('BASEBALL_API_RETRY_TIMES', 2),
        'sleep_milliseconds' => (int) env('BASEBALL_API_RETRY_SLEEP_MILLISECONDS', 100),
    ],
];
