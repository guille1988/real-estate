<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\PropertyMessageIndexData;
use App\Enums\PaginationDirectionEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyMessageSortEnum;
use App\Enums\PropertyTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PropertyMessageIndexRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'read' => ['nullable', 'boolean'],
            'property_type' => ['nullable', 'string', Rule::in(PropertyTypeEnum::frontendValues())],
            'budget' => ['nullable', 'string', Rule::enum(PropertyMessageBudgetEnum::class)],
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
            'search' => ['nullable', 'string', 'between:1,200'],
            'sort' => ['nullable', 'string', Rule::in(PropertyMessageSortEnum::frontendValues())],
            'direction' => ['nullable', 'string', Rule::in(PaginationDirectionEnum::frontendValues())],
        ];
    }

    public function toData(): PropertyMessageIndexData
    {
        $validated = $this->safe();

        return PropertyMessageIndexData::from([
            'read' => $validated->filled('read')
                ? $validated->boolean('read')
                : null,
            'property_type' => $validated->filled('property_type')
                ? PropertyTypeEnum::fromFrontend($validated->string('property_type')->toString())
                : null,
            'budget' => $validated->filled('budget')
                ? PropertyMessageBudgetEnum::from($validated->string('budget')->toString())
                : null,
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
            'search' => $validated->filled('search')
                ? $validated->string('search')->toString()
                : null,
            'sort' => $validated->filled('sort')
                ? PropertyMessageSortEnum::fromFrontend($validated->string('sort')->toString())
                : null,
            'direction' => $validated->filled('direction')
                ? PaginationDirectionEnum::fromFrontend($validated->string('direction')->toString())
                : null,
        ]);
    }
}
