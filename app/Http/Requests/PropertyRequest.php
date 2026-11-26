<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\PropertyData;
use App\Enums\PropertyAreaRangeEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyPriceRangeEnum;
use App\Enums\PropertyTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PropertyRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
            'search' => ['nullable', 'string', 'between:1,200'],
            'location' => ['nullable', Rule::in(PropertyLocationEnum::frontendValues())],
            'type' => ['nullable', Rule::in(PropertyTypeEnum::frontendValues())],
            'price' => ['nullable', Rule::enum(PropertyPriceRangeEnum::class)],
            'area' => ['nullable', Rule::enum(PropertyAreaRangeEnum::class)],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    public function toData(): PropertyData
    {
        $validated = $this->safe();

        return PropertyData::from([
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
            'search' => $validated->filled('search')
                ? $validated->string('search')->toString()
                : null,
            'location' => $validated->filled('location')
                ? PropertyLocationEnum::fromFrontend($validated->string('location')->toString())
                : null,
            'type' => $validated->filled('type')
                ? PropertyTypeEnum::fromFrontend($validated->string('type')->toString())
                : null,
            'price' => $validated->filled('price')
                ? PropertyPriceRangeEnum::from($validated->string('price')->toString())
                : null,
            'area' => $validated->filled('area')
                ? PropertyAreaRangeEnum::from($validated->string('area')->toString())
                : null,
            'is_featured' => $validated->filled('is_featured')
                ? $validated->boolean('is_featured')
                : null,
        ]);
    }
}
