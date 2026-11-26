<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\ImageUpdateData;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ImageUpdateRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'property' => ['required', 'string', Rule::exists(Property::class, 'uuid')],
            'is_default' => ['required', 'boolean'],
        ];
    }

    public function toData(): ImageUpdateData
    {
        $validated = $this->safe();

        return ImageUpdateData::from([
            'property' => $validated->string('property')->toString(),
            'is_default' => $validated->boolean('is_default'),
        ]);
    }
}
