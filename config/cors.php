<?php

declare(strict_types=1);

$rawOrigins = trim((string) env('CORS_ORIGIN', '*'));

$allowedOrigins = $rawOrigins === '*' || $rawOrigins === ''
    ? ['*']
    : array_values(array_filter(
        array_map('trim', explode(',', $rawOrigins)),
        static fn (string $origin): bool => $origin !== '',
    ));

return [
    'paths' => [
        ltrim((string) env('API_PREFIX', 'api'), '/').'/*',
        ltrim((string) env('SWAGGER_PATH', 'docs'), '/'),
        ltrim((string) env('SWAGGER_PATH', 'docs'), '/').'-json',
        'sanctum/csrf-cookie',
    ],
    'allowed_methods' => ['*'],
    'allowed_origins' => $allowedOrigins,
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => ['X-Request-ID'],
    'max_age' => 3600,
    'supports_credentials' => $allowedOrigins !== ['*'],
];
