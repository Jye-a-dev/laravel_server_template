<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

final class EnvValidator
{
    private const ALLOWED_ENVIRONMENTS = [
        'local',
        'development',
        'staging',
        'production',
        'testing',
    ];

    /**
     * Validate critical environment configuration on application boot.
     */
    public static function validate(): void
    {
        $errors = [];

        $appName = trim((string) config('app.name', ''));
        if ($appName === '') {
            $errors[] = 'APP_NAME must be a non-empty string.';
        }

        $appEnv = (string) config('app.env', '');
        if (!in_array($appEnv, self::ALLOWED_ENVIRONMENTS, true)) {
            $errors[] = sprintf(
                'APP_ENV must be one of [%s], got "%s".',
                implode(', ', self::ALLOWED_ENVIRONMENTS),
                $appEnv,
            );
        }

        $appKey = (string) config('app.key', '');
        if (!self::isValidAppKey($appKey)) {
            $errors[] = 'APP_KEY must be set to a valid 32-byte key (or base64:<32-bytes>).';
        }

        $rawPort = config('app.raw_port', '3000');
        $portString = (is_int($rawPort) || is_string($rawPort)) ? trim((string) $rawPort) : '';
        if ($portString === '' || !ctype_digit($portString)) {
            $errors[] = 'PORT must be an integer between 1 and 65535 (default: 3000).';
        } else {
            $port = (int) $portString;
            if ($port < 1 || $port > 65535) {
                $errors[] = 'PORT must be between 1 and 65535.';
            }
        }

        $rawApiPrefix = config('app.raw_api_prefix', '/api');
        $apiPrefix = is_string($rawApiPrefix) ? trim($rawApiPrefix) : '';
        if ($apiPrefix === '' || !str_starts_with($apiPrefix, '/')) {
            $errors[] = 'API_PREFIX must be a non-empty path starting with "/".';
        }

        $rawSwaggerPath = config('app.raw_swagger_path', '/docs');
        $swaggerPath = is_string($rawSwaggerPath) ? trim($rawSwaggerPath) : '';
        if ($swaggerPath === '' || !str_starts_with($swaggerPath, '/')) {
            $errors[] = 'SWAGGER_PATH must be a non-empty path starting with "/".';
        }

        $rawCorsOrigin = config('app.cors_origin', '*');
        $corsOrigin = is_string($rawCorsOrigin) ? trim($rawCorsOrigin) : '';
        if ($corsOrigin === '') {
            $errors[] = 'CORS_ORIGIN must not be empty (use "*" or comma-separated origins).';
        }

        if ($errors !== []) {
            throw new RuntimeException(
                'Invalid environment configuration: '.implode(' ', $errors),
            );
        }
    }

    private static function isValidAppKey(string $key): bool
    {
        if ($key === '') {
            return false;
        }

        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);

            return $decoded !== false && strlen($decoded) === 32;
        }

        return strlen($key) === 32;
    }
}
