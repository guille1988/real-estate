<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\LocaleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class LocaleRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'locale' => ['required', 'string', Rule::in(LocaleEnum::frontendValues())],
        ];
    }
}
