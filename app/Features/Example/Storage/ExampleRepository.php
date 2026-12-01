<?php

declare(strict_types=1);

namespace App\Features\Example\Storage;

use App\Features\Example\Data\CreateExampleData;
use App\Features\Example\Data\ExampleData;
use App\Features\Example\Data\UpdateExampleData;
use Illuminate\Support\Str;

/**
 * Lightweight file-backed / in-memory repository for zero-DB template usage.
 *
 * @phpstan-type ExampleRecord array{
 *     id: string,
 *     title: string,
 *     description: string|null,
 *     status: string,
 *     created_at: string,
 *     updated_at: string,
 * }
 */
final class ExampleRepository
{
    /** @var array<string, ExampleRecord>|null */
    private static ?array $memoryStore = null;

    /**
     * @return list<ExampleData>
     */
    public function all(): array
    {
        $records = $this->loadRecords();

        return array_values(array_map(
            static fn (array $record): ExampleData => ExampleData::fromArray($record),
            $records,
        ));
    }

    public function find(string $id): ?ExampleData
    {
        $records = $this->loadRecords();

        if (!isset($records[$id])) {
            return null;
        }

        return ExampleData::fromArray($records[$id]);
    }

    public function create(CreateExampleData $input): ExampleData
    {
        $records = $this->loadRecords();
        $now = now()->toIso8601String();
        $id = (string) Str::uuid();

        $record = [
            'id' => $id,
            'title' => $input->title,
            'description' => $input->description,
            'status' => $input->status,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        $records[$id] = $record;
        $this->saveRecords($records);

        return ExampleData::fromArray($record);
    }

    public function update(string $id, UpdateExampleData $input): ?ExampleData
    {
        $records = $this->loadRecords();

        if (!isset($records[$id])) {
            return null;
        }

        $existing = $records[$id];
        $updated = [
            'id' => $existing['id'],
            'title' => $input->title ?? $existing['title'],
            'description' => $input->hasDescription ? $input->description : $existing['description'],
            'status' => $input->status ?? $existing['status'],
            'created_at' => $existing['created_at'],
            'updated_at' => now()->toIso8601String(),
        ];

        $records[$id] = $updated;
        $this->saveRecords($records);

        return ExampleData::fromArray($updated);
    }

    public function delete(string $id): bool
    {
        $records = $this->loadRecords();

        if (!isset($records[$id])) {
            return false;
        }

        unset($records[$id]);
        $this->saveRecords($records);

        return true;
    }

    public static function resetMemoryStore(): void
    {
        self::$memoryStore = null;
    }

    /**
     * @return array<string, ExampleRecord>
     */
    private function loadRecords(): array
    {
        if (app()->runningUnitTests()) {
            if (self::$memoryStore === null) {
                self::$memoryStore = $this->seedRecords();
            }

            return self::$memoryStore;
        }

        $path = $this->storagePath();
        if (is_file($path)) {
            $raw = file_get_contents($path);
            if ($raw !== false) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    /** @var array<string, ExampleRecord> $decoded */
                    return $decoded;
                }
            }
        }

        $seeded = $this->seedRecords();
        $this->saveRecords($seeded);

        return $seeded;
    }

    /**
     * @param  array<string, ExampleRecord>  $records
     */
    private function saveRecords(array $records): void
    {
        if (app()->runningUnitTests()) {
            self::$memoryStore = $records;

            return;
        }

        $path = $this->storagePath();
        $directory = dirname($path);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents(
            $path,
            json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            LOCK_EX,
        );
    }

    private function storagePath(): string
    {
        return storage_path('app/examples.json');
    }

    /**
     * @return array<string, ExampleRecord>
     */
    private function seedRecords(): array
    {
        $now = now()->toIso8601String();
        $seedId = '00000000-0000-4000-8000-000000000001';

        return [
            $seedId => [
                'id' => $seedId,
                'title' => 'Sample Laravel API Item',
                'description' => 'Default in-memory/file-backed example item ready for CRUD operations.',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
    }
}
