<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\TurnstileRule;
use Illuminate\Foundation\Http\FormRequest;

final class SubscriberRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(TurnstileRule $turnstileRule): array
    {
        return [
            'email' => ['required', 'string', 'email', 'between:7,200'],
            'captcha_token' => [$turnstileRule],
        ];
    }
}
