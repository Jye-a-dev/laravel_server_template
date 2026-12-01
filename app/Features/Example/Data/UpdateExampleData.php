<?php

declare(strict_types=1);

namespace App\Features\Example\Data;

final readonly class UpdateExampleData
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public bool $hasDescription = false,
        public ?string $status = null,
    ) {}
}
