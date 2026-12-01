<?php

declare(strict_types=1);

namespace App\Features\Example\Data;

final readonly class ExampleData
{
    public function __construct(
        public string $id,
        public string $title,
        public ?string $description,
        public string $status,
        public string $createdAt,
        public string $updatedAt,
    ) {}

    /**
     * @param  array{
     *     id: string,
     *     title: string,
     *     description: string|null,
     *     status: string,
     *     created_at: string,
     *     updated_at: string,
     * }  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            id: $payload['id'],
            title: $payload['title'],
            description: $payload['description'],
            status: $payload['status'],
            createdAt: $payload['created_at'],
            updatedAt: $payload['updated_at'],
        );
    }

    /**
     * @return array{
     *     id: string,
     *     title: string,
     *     description: string|null,
     *     status: string,
     *     created_at: string,
     *     updated_at: string,
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
