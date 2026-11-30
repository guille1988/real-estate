<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\PropertyMessageData;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyTypeEnum;
use App\Rules\TurnstileRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PropertyMessageRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(TurnstileRule $turnstileRule): array
    {
        return [
            'first_name' => ['required', 'string', 'between:2,200'],
            'last_name' => ['required', 'string', 'between:2,200'],
            'email' => ['required', 'string', 'email', 'between:7,200'],
            'phone' => ['required', 'string', 'between:8,20'],
            'location' => ['required', Rule::in(PropertyLocationEnum::frontendValues())],
            'property_type' => ['required', Rule::in(PropertyTypeEnum::frontendValues())],
            'budget' => ['required', 'string', Rule::in(PropertyMessageBudgetEnum::frontendValues())],
            'bedrooms' => ['required', 'integer', 'between:1,10'],
            'bathrooms' => ['required', 'integer', 'between:1,10'],
            'message' => ['nullable', 'string', 'between:2,2000'],
            'terms_agreed' => ['accepted'],
            'captcha_token' => [$turnstileRule],
        ];
    }

    public function toData(): PropertyMessageData
    {
        $validated = $this->safe();

        return PropertyMessageData::from([
            'first_name' => $validated->string('first_name')->toString(),
            'last_name' => $validated->string('last_name')->toString(),
            'email' => $validated->string('email')->toString(),
            'phone' => $validated->string('phone')->toString(),
            'location' => PropertyLocationEnum::fromFrontend($validated->string('location')->toString()),
            'property_type' => PropertyTypeEnum::fromFrontend($validated->string('property_type')->toString()),
            'budget' => PropertyMessageBudgetEnum::fromFrontend($validated->string('budget')->toString()),
            'bedrooms' => $validated->integer('bedrooms'),
            'bathrooms' => $validated->integer('bathrooms'),
            'message' => $validated->filled('message')
                ? $validated->string('message')->toString()
                : null,
        ]);
    }
}
