<?php

declare(strict_types=1);

namespace App\Support;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class RequestIdMiddleware
{
    private const HEADER_NAME = 'X-Request-ID';

    /**
     * Correlate requests with X-Request-ID and emit structured request logs.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $incomingId = $request->header(self::HEADER_NAME);
        $requestId = is_string($incomingId) && trim($incomingId) !== ''
            ? trim($incomingId)
            : (string) Str::uuid();

        $request->attributes->set('request_id', $requestId);
        Log::withContext(['request_id' => $requestId]);

        $startedAt = hrtime(true);
        $response = $next($request);
        $durationMs = round((hrtime(true) - $startedAt) / 1_000_000, 2);

        $response->headers->set(self::HEADER_NAME, $requestId);

        Log::info('http.request', [
            'method' => $request->getMethod(),
            'path' => '/'.ltrim($request->path(), '/'),
            'status' => $response->getStatusCode(),
            'duration_ms' => $durationMs,
            'ip' => $request->ip(),
        ]);

        return $response;
    }
}
