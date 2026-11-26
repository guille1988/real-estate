<?php

declare(strict_types=1);

namespace App\Http\Requests;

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
            'email' => ['required', 'string', 'email', 'between:7,200'],
            'phone' => ['required', 'string', 'between:8,20'],
            'message' => ['nullable', 'string', 'between:2,2000'],
            'terms_agreed' => ['accepted'],
        ];
    }
}
