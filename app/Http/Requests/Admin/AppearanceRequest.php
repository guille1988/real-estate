<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\AppearanceEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class AppearanceRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'appearance' => ['required', 'string', Rule::in(AppearanceEnum::frontendValues())],
        ];
    }
}
