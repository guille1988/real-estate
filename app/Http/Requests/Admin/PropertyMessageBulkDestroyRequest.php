<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\PropertyMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PropertyMessageBulkDestroyRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'uuids' => ['required', 'array', 'min:1'],
            'uuids.*' => ['required', 'string', 'between:1,200', Rule::exists(PropertyMessage::class, 'uuid')],
        ];
    }
}
