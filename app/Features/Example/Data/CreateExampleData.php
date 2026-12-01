<?php

declare(strict_types=1);

namespace App\Features\Example\Data;

final readonly class CreateExampleData
{
    public function __construct(
        public string $title,
        public ?string $description = null,
        public string $status = 'active',
    ) {}
}
