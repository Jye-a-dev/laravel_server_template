<?php

declare(strict_types=1);

namespace App\Features\Example\Actions;

use App\Features\Example\Data\ExampleData;
use App\Features\Example\Storage\ExampleRepository;
use App\Support\AppException;

final readonly class GetExampleAction
{
    public function __construct(
        private ExampleRepository $repository,
    ) {}

    public function execute(string $id): ExampleData
    {
        $example = $this->repository->find($id);

        if ($example === null) {
            throw AppException::notFound(sprintf('Example "%s" was not found.', $id));
        }

        return $example;
    }
}
