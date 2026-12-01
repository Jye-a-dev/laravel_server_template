<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Laravel API Template'),
    'env' => env('APP_ENV', 'local'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost:3000'),
    'port' => (int) env('PORT', 3000),
    'api_prefix' => '/'.ltrim((string) env('API_PREFIX', 'api'), '/'),
    'swagger_path' => '/'.ltrim((string) env('SWAGGER_PATH', 'docs'), '/'),
    'raw_port' => env('PORT', '3000'),
    'raw_api_prefix' => env('API_PREFIX', '/api'),
    'raw_swagger_path' => env('SWAGGER_PATH', '/docs'),
    'cors_origin' => env('CORS_ORIGIN', '*'),
    'timezone' => 'UTC',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => array_filter(
        explode(',', (string) env('APP_PREVIOUS_KEYS', '')),
    ),
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],
];
