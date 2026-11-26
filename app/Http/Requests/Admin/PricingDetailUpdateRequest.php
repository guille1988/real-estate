<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\PricingDetailUpdateData;
use App\Enums\PricingDetailCategoryEnum;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PricingDetailUpdateRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'property' => ['required', 'string', 'between:2,100', Rule::exists(Property::class, 'uuid')],
            'name' => ['required', 'string', 'between:2,200'],
            'category' => ['required', 'string', Rule::in(PricingDetailCategoryEnum::frontendValues())],
            'price' => ['required', 'integer', 'between:1,100000000'],
            'description' => ['required', 'string', 'between:2,200'],
        ];
    }

    public function toData(): PricingDetailUpdateData
    {
        $validated = $this->safe();

        return PricingDetailUpdateData::from([
            'property' => $validated->string('property')->toString(),
            'name' => $validated->string('name')->toString(),
            'category' => PricingDetailCategoryEnum::fromFrontend($validated->string('category')->toString()),
            'price' => $validated->integer('price'),
            'description' => $validated->string('description')->toString(),
        ]);
    }
}
