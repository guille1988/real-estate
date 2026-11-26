<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\PricingDetailStoreData;
use App\Enums\PricingDetailCategoryEnum;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PricingDetailStoreRequest extends FormRequest
{
    /**
     * The names the messages give to the fields of a list: each one says which item it is about.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'pricing_details.*.name' => 'name of the :ordinal-position pricing detail',
            'pricing_details.*.description' => 'description of the :ordinal-position pricing detail',
            'pricing_details.*.price' => 'price of the :ordinal-position pricing detail',
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'property' => ['required', 'string', Rule::exists(Property::class, 'uuid')],
            'category' => ['required', 'string', Rule::in(PricingDetailCategoryEnum::frontendValues())],
            'pricing_details' => ['required', 'array', 'min:1'],
            'pricing_details.*.name' => ['required', 'string', 'between:2,200'],
            'pricing_details.*.description' => ['required', 'string', 'between:2,200'],
            'pricing_details.*.price' => ['required', 'integer', 'digits_between:1,1000000000'],
        ];
    }

    public function toData(): PricingDetailStoreData
    {
        $validated = $this->safe();

        return PricingDetailStoreData::from([
            'property' => $validated->string('property')->toString(),
            'category' => PricingDetailCategoryEnum::fromFrontend($validated->string('category')->toString()),
            'pricing_details' => $validated->array('pricing_details'),
        ]);
    }
}
