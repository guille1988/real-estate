<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\PropertyStoreOrUpdateData;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyTypeEnum;
use App\Models\Property;
use Illuminate\Container\Attributes\RouteParameter;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PropertyUpdateRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(#[RouteParameter('property')] Property $property): array
    {
        return [
            'title' => [
                'required',
                'string',
                'between:2,200',
                Rule::unique(Property::class, 'title')
                    ->ignore($property),
            ],
            'caption' => ['required', 'string', 'between:2,200'],
            'address' => ['required', 'string', 'between:2,200'],
            'description' => ['required', 'string', 'between:2,1000'],
            'bedrooms' => ['required', 'integer', 'between:1,10'],
            'bathrooms' => ['required', 'integer', 'between:1,10'],
            'area' => ['required', 'integer', 'between:10,1000000'],
            'price' => ['required', 'integer', 'between:100000,1000000000'],
            'type' => ['required', 'string', Rule::in(PropertyTypeEnum::frontendValues())],
            'location' => ['required', 'string', Rule::in(PropertyLocationEnum::frontendValues())],
            'is_featured' => ['required', 'boolean'],
        ];
    }

    public function toData(): PropertyStoreOrUpdateData
    {
        $validated = $this->safe();

        return PropertyStoreOrUpdateData::from([
            'title' => $validated->string('title')->toString(),
            'caption' => $validated->string('caption')->toString(),
            'address' => $validated->string('address')->toString(),
            'description' => $validated->string('description')->toString(),
            'bedrooms' => $validated->integer('bedrooms'),
            'bathrooms' => $validated->integer('bathrooms'),
            'area' => $validated->integer('area'),
            'price' => $validated->integer('price'),
            'type' => PropertyTypeEnum::fromFrontend($validated->string('type')->toString()),
            'location' => PropertyLocationEnum::fromFrontend($validated->string('location')->toString()),
            'is_featured' => $validated->boolean('is_featured'),
        ]);
    }
}
