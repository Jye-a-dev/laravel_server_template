<?php

declare(strict_types=1);

use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/health', static function (): JsonResponse {
    $uptime = defined('LARAVEL_START')
        ? round(microtime(true) - (float) LARAVEL_START, 4)
        : 0.0;

    return ApiResponse::success(
        data: [
            'status' => 'ok',
            'uptime' => $uptime,
            'environment' => (string) config('app.env', 'local'),
            'version' => sprintf('Laravel %s / PHP %s', app()->version(), PHP_VERSION),
        ],
        message: 'Service is healthy',
    );
});

require app_path('Features/Example/routes.php');
