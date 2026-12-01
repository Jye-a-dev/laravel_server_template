<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Features\Example\Storage\ExampleRepository;
use Tests\TestCase;

final class ExampleCrudTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        ExampleRepository::resetMemoryStore();
    }

    public function test_can_crud_examples(): void
    {
        $this->getJson('/api/examples')
            ->assertOk()
            ->assertJsonPath('success', true);

        $createResponse = $this->postJson('/api/examples', [
            'title' => 'New Feature Slice',
            'description' => 'Testing CRUD endpoint',
            'status' => 'active',
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'New Feature Slice');

        $id = (string) $createResponse->json('data.id');

        $this->getJson("/api/examples/{$id}")
            ->assertOk()
            ->assertJsonPath('data.id', $id);

        $this->patchJson("/api/examples/{$id}", [
            'status' => 'archived',
        ])
            ->assertOk()
            ->assertJsonPath('data.status', 'archived');

        $this->deleteJson("/api/examples/{$id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson("/api/examples/{$id}")
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }

    public function test_validation_error_returns_unified_json(): void
    {
        $this->postJson('/api/examples', [
            'title' => 'A',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['success', 'data' => ['errors'], 'message', 'timestamp']);
    }
}
