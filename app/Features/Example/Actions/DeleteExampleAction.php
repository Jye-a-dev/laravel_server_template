<?php

declare(strict_types=1);

namespace App\Features\Example\Actions;

use App\Features\Example\Storage\ExampleRepository;
use App\Support\AppException;

final readonly class DeleteExampleAction
{
    public function __construct(
        private ExampleRepository $repository,
    ) {}

    public function execute(string $id): void
    {
        if (!$this->repository->delete($id)) {
            throw AppException::notFound(sprintf('Example "%s" was not found.', $id));
        }
    }
}
