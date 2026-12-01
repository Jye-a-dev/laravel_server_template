<?php

declare(strict_types=1);

use App\Support\ApiResponse;
use App\Support\AppException;
use App\Support\RequestIdMiddleware;
use App\Support\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Env;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

$rawApiPrefix = Env::get('API_PREFIX', 'api');
$apiPrefix = ltrim(is_string($rawApiPrefix) ? $rawApiPrefix : 'api', '/');

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: $apiPrefix !== '' ? $apiPrefix : 'api',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append([
            RequestIdMiddleware::class,
            SecurityHeadersMiddleware::class,
        ]);

        $middleware->api(append: [
            'throttle:api',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            static fn (Request $request, Throwable $e): bool => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(static function (ValidationException $e, Request $request): JsonResponse {
            return ApiResponse::error(
                message: 'Validation failed',
                status: 422,
                data: ['errors' => $e->errors()],
            );
        });

        $exceptions->render(static function (AppException $e, Request $request): JsonResponse {
            return ApiResponse::error(
                message: $e->getMessage(),
                status: $e->getStatusCode(),
                data: $e->getDetails(),
            );
        });

        $exceptions->render(static function (NotFoundHttpException $e, Request $request): JsonResponse {
            return ApiResponse::error(
                message: 'Resource not found',
                status: 404,
            );
        });

        $exceptions->render(static function (HttpExceptionInterface $e, Request $request): JsonResponse {
            return ApiResponse::error(
                message: $e->getMessage() !== '' ? $e->getMessage() : 'HTTP error',
                status: $e->getStatusCode(),
            );
        });

        $exceptions->render(static function (Throwable $e, Request $request): JsonResponse {
            $debug = (bool) config('app.debug', false);

            return ApiResponse::error(
                message: $debug ? $e->getMessage() : 'Internal server error',
                status: 500,
                data: $debug ? ['exception' => $e::class] : null,
            );
        });
    })
    ->create();
