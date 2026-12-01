<?php

declare(strict_types=1);

namespace App\Features\Example\Actions;

use App\Features\Example\Data\ExampleData;
use App\Features\Example\Data\UpdateExampleData;
use App\Features\Example\Storage\ExampleRepository;
use App\Support\AppException;

final readonly class UpdateExampleAction
{
    public function __construct(
        private ExampleRepository $repository,
    ) {}

    public function execute(string $id, UpdateExampleData $data): ExampleData
    {
        $updated = $this->repository->update($id, $data);

        if ($updated === null) {
            throw AppException::notFound(sprintf('Example "%s" was not found.', $id));
        }

        return $updated;
    }
}
