<?php

declare(strict_types=1);

namespace App\Features\Example\Actions;

use App\Features\Example\Data\CreateExampleData;
use App\Features\Example\Data\ExampleData;
use App\Features\Example\Storage\ExampleRepository;

final readonly class CreateExampleAction
{
    public function __construct(
        private ExampleRepository $repository,
    ) {}

    public function execute(CreateExampleData $data): ExampleData
    {
        return $this->repository->create($data);
    }
}
