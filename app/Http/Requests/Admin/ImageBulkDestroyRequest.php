<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\ImageBulkDestroyData;
use App\Models\Image;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ImageBulkDestroyRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'uuids' => ['required', 'array', 'min:1'],
            'uuids.*' => ['required', 'string', 'between:1,200', Rule::exists(Image::class, 'uuid')],
        ];
    }

    public function toData(): ImageBulkDestroyData
    {
        $validated = $this->safe();

        return ImageBulkDestroyData::from([
            'uuids' => $validated->array('uuids'),
        ]);
    }
}
