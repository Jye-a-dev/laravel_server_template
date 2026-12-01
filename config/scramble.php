<?php

declare(strict_types=1);

$apiPrefix = ltrim((string) env('API_PREFIX', 'api'), '/');
$swaggerPath = ltrim((string) env('SWAGGER_PATH', 'docs'), '/');

return [
    'api_path' => $apiPrefix !== '' ? $apiPrefix : 'api',
    'api_domain' => null,
    'export_path' => 'api.json',
    'ui_path' => $swaggerPath !== '' ? $swaggerPath : 'docs',
    'json_path' => ($swaggerPath !== '' ? $swaggerPath : 'docs').'-json',
    'info' => [
        'version' => env('API_VERSION', '1.0.0'),
        'description' => 'Production-ready Laravel 13 Slim Skeleton API documentation (OpenAPI 3.1).',
    ],
    'servers' => null,
    'enum_cases_description_strategy' => 'description',
    'middleware' => [
        'web',
    ],
    'extensions' => [],
];
