<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Subscriber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SubscriberBulkDestroyRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'uuids' => ['required', 'array', 'min:1'],
            'uuids.*' => ['required', 'string', 'between:1,200', Rule::exists(Subscriber::class, 'uuid')],
        ];
    }
}
