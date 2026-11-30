<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\ContactMessageData;
use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Rules\TurnstileRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ContactMessageRequest extends FormRequest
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
            'inquiry_type' => ['required', Rule::in(ContactMessageInquiryTypeEnum::frontendValues())],
            'source' => ['required', 'string', Rule::in(ContactMessageSourceEnum::frontendValues())],
            'message' => ['nullable', 'string', 'between:2,2000'],
            'terms_agreed' => ['accepted'],
            'captcha_token' => [$turnstileRule],
        ];
    }

    public function toData(): ContactMessageData
    {
        $validated = $this->safe();

        return ContactMessageData::from([
            'first_name' => $validated->string('first_name')->toString(),
            'last_name' => $validated->string('last_name')->toString(),
            'email' => $validated->string('email')->toString(),
            'phone' => $validated->string('phone')->toString(),
            'inquiry_type' => ContactMessageInquiryTypeEnum::fromFrontend($validated->string('inquiry_type')->toString()),
            'source' => ContactMessageSourceEnum::fromFrontend($validated->string('source')->toString()),
            'message' => $validated->filled('message')
                ? $validated->string('message')->toString()
                : null,
        ]);
    }
}
