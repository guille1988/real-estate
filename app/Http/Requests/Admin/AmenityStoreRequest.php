<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\AmenityStoreData;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class AmenityStoreRequest extends FormRequest
{
    /**
     * The names the messages give to the fields of a list: each one says which item it is about.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'amenities.*.description' => 'description of the :ordinal-position amenity',
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'property' => ['required', 'string', Rule::exists(Property::class, 'uuid')],
            'amenities' => ['required', 'array', 'min:1'],
            'amenities.*.description' => ['required', 'string', 'between:2,200'],
        ];
    }

    public function toData(): AmenityStoreData
    {
        $validated = $this->safe();

        return AmenityStoreData::from([
            'property' => $validated->string('property')->toString(),
            'amenities' => $validated->array('amenities'),
        ]);
    }
}
