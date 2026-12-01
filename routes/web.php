<?php

declare(strict_types=1);

use App\Support\ApiResponse;
use Dedoc\Scramble\Scramble;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

$uiPath = ltrim((string) config('scramble.ui_path', 'docs'), '/');
$jsonPath = ltrim((string) config('scramble.json_path', 'docs-json'), '/');

Scramble::registerUiRoute(path: $uiPath !== '' ? $uiPath : 'docs');
Scramble::registerJsonSpecificationRoute(path: $jsonPath !== '' ? $jsonPath : 'docs-json');

Route::get('/', static function (): JsonResponse {
    return ApiResponse::success(
        data: [
            'name' => config('app.name'),
            'health' => config('app.api_prefix', '/api').'/health',
            'docs' => config('app.swagger_path', '/docs'),
            'openapi' => config('app.swagger_path', '/docs').'-json',
        ],
        message: 'API service is running',
    );
});
