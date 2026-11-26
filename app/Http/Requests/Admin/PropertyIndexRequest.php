<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\PropertyIndexData;
use App\Enums\PaginationDirectionEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertySortEnum;
use App\Enums\PropertyTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PropertyIndexRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
            'search' => ['nullable', 'string', 'between:1,200'],
            'sort' => ['nullable', 'string', Rule::in(PropertySortEnum::frontendValues())],
            'direction' => ['nullable', 'string', Rule::in(PaginationDirectionEnum::frontendValues())],
            'bedrooms' => ['nullable', 'integer', 'digits_between:1,20'],
            'bathrooms' => ['nullable', 'integer', 'digits_between:1,20'],
            'type' => ['nullable', Rule::in(PropertyTypeEnum::frontendValues())],
            'location' => ['nullable', Rule::in(PropertyLocationEnum::frontendValues())],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    public function toData(): PropertyIndexData
    {
        $validated = $this->safe();

        return PropertyIndexData::from([
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
            'search' => $validated->filled('search')
                ? $validated->string('search')->toString()
                : null,
            'sort' => $validated->filled('sort')
                ? PropertySortEnum::fromFrontend($validated->string('sort')->toString())
                : null,
            'direction' => $validated->filled('direction')
                ? PaginationDirectionEnum::fromFrontend($validated->string('direction')->toString())
                : null,
            'bedrooms' => $validated->filled('bedrooms')
                ? $validated->integer('bedrooms')
                : null,
            'bathrooms' => $validated->filled('bathrooms')
                ? $validated->integer('bathrooms')
                : null,
            'type' => $validated->filled('type')
                ? PropertyTypeEnum::fromFrontend($validated->string('type')->toString())
                : null,
            'location' => $validated->filled('location')
                ? PropertyLocationEnum::fromFrontend($validated->string('location')->toString())
                : null,
            'is_featured' => $validated->filled('is_featured')
                ? $validated->boolean('is_featured')
                : null,
        ]);
    }
}
