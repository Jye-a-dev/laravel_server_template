<?php

declare(strict_types=1);

namespace App\Features\Example\Http\Controllers;

use App\Features\Example\Actions\CreateExampleAction;
use App\Features\Example\Actions\DeleteExampleAction;
use App\Features\Example\Actions\GetExampleAction;
use App\Features\Example\Actions\ListExamplesAction;
use App\Features\Example\Actions\UpdateExampleAction;
use App\Features\Example\Data\ExampleData;
use App\Features\Example\Http\Requests\StoreExampleRequest;
use App\Features\Example\Http\Requests\UpdateExampleRequest;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

final class ExampleController
{
    /**
     * List all example resources.
     */
    public function index(ListExamplesAction $action): JsonResponse
    {
        $items = array_map(
            static fn (ExampleData $item): array => $item->toArray(),
            $action->execute(),
        );

        return ApiResponse::success(
            data: $items,
            message: 'Examples retrieved successfully',
        );
    }

    /**
     * Get a single example resource by ID.
     */
    public function show(string $id, GetExampleAction $action): JsonResponse
    {
        return ApiResponse::success(
            data: $action->execute($id)->toArray(),
            message: 'Example retrieved successfully',
        );
    }

    /**
     * Create a new example resource.
     */
    public function store(StoreExampleRequest $request, CreateExampleAction $action): JsonResponse
    {
        $created = $action->execute($request->toDto());

        return ApiResponse::success(
            data: $created->toArray(),
            message: 'Example created successfully',
            status: 201,
        );
    }

    /**
     * Partially update an existing example resource.
     */
    public function update(
        string $id,
        UpdateExampleRequest $request,
        UpdateExampleAction $action,
    ): JsonResponse {
        $updated = $action->execute($id, $request->toDto());

        return ApiResponse::success(
            data: $updated->toArray(),
            message: 'Example updated successfully',
        );
    }

    /**
     * Delete an example resource.
     */
    public function destroy(string $id, DeleteExampleAction $action): JsonResponse
    {
        $action->execute($id);

        return ApiResponse::success(
            data: null,
            message: 'Example deleted successfully',
        );
    }
}
