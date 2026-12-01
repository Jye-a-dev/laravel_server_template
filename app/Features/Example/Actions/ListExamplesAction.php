<?php

declare(strict_types=1);

namespace App\Features\Example\Actions;

use App\Features\Example\Data\ExampleData;
use App\Features\Example\Storage\ExampleRepository;

final readonly class ListExamplesAction
{
    public function __construct(
        private ExampleRepository $repository,
    ) {}

    /**
     * @return list<ExampleData>
     */
    public function execute(): array
    {
        return $this->repository->all();
    }
}
