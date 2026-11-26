<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\PropertyInquireData;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PropertyInquireRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'property_uuid' => ['required', 'string', Rule::exists(Property::class, 'uuid')],
            'first_name' => ['required', 'string', 'between:2,200'],
            'last_name' => ['required', 'string', 'between:2,200'],
            'email' => ['required', 'string', 'email'],
            'phone' => ['required', 'string', 'between:8,20'],
            'message' => ['nullable', 'string', 'between:2,2000'],
            'terms_agreed' => ['accepted'],
        ];
    }

    public function toData(): PropertyInquireData
    {
        $validated = $this->safe();

        return PropertyInquireData::from([
            'property_uuid' => $validated->string('property_uuid')->toString(),
            'first_name' => $validated->string('first_name')->toString(),
            'last_name' => $validated->string('last_name')->toString(),
            'email' => $validated->string('email')->toString(),
            'phone' => $validated->string('phone')->toString(),
            'message' => $validated->filled('message')
                ? $validated->string('message')->toString()
                : null,
            'terms_agreed' => $validated->boolean('terms_agreed'),
        ]);
    }
}
