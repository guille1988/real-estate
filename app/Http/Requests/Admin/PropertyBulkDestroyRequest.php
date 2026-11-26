<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\PropertyBulkDestroyData;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PropertyBulkDestroyRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'uuids' => ['required', 'array', 'min:1'],
            'uuids.*' => ['required', 'string', 'between:1,200', Rule::exists(Property::class, 'uuid')],
        ];
    }

    public function toData(): PropertyBulkDestroyData
    {
        $validated = $this->safe();

        return PropertyBulkDestroyData::from([
            'uuids' => $validated->array('uuids'),
        ]);
    }
}
