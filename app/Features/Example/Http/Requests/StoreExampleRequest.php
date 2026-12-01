<?php

declare(strict_types=1);

namespace App\Features\Example\Http\Requests;

use App\Features\Example\Data\CreateExampleData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreExampleRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'archived', 'draft'])],
        ];
    }

    public function toDto(): CreateExampleData
    {
        /** @var array{title: string, description?: string|null, status?: string} $validated */
        $validated = $this->validated();

        return new CreateExampleData(
            title: $validated['title'],
            description: $validated['description'] ?? null,
            status: $validated['status'] ?? 'active',
        );
    }
}
