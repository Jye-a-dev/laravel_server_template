<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class HealthTest extends TestCase
{
    public function test_health_endpoint_returns_unified_json_payload(): void
    {
        $response = $this->getJson('/api/health');

        $response
            ->assertOk()
            ->assertHeader('X-Request-ID')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertJsonStructure([
                'success',
                'data' => ['status', 'uptime', 'environment', 'version'],
                'message',
                'timestamp',
            ])
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'ok')
            ->assertJsonPath('message', 'Service is healthy');
    }
}
