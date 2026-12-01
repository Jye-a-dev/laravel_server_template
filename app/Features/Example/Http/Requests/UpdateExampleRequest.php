<?php

declare(strict_types=1);

namespace App\Features\Example\Http\Requests;

use App\Features\Example\Data\UpdateExampleData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateExampleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'min:2', 'max:120'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'archived', 'draft'])],
        ];
    }

    public function toDto(): UpdateExampleData
    {
        /** @var array{title?: string, description?: string|null, status?: string} $validated */
        $validated = $this->validated();

        return new UpdateExampleData(
            title: $validated['title'] ?? null,
            description: $validated['description'] ?? null,
            hasDescription: array_key_exists('description', $validated),
            status: $validated['status'] ?? null,
        );
    }
}
