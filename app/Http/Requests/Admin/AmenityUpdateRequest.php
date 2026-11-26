<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\AmenityUpdateData;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class AmenityUpdateRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'property' => ['required', 'string', 'between:2,100', Rule::exists(Property::class, 'uuid')],
            'description' => ['required', 'string', 'between:2,200'],
        ];
    }

    public function toData(): AmenityUpdateData
    {
        $validated = $this->safe();

        return AmenityUpdateData::from([
            'property' => $validated->string('property')->toString(),
            'description' => $validated->string('description')->toString(),
        ]);
    }
}
