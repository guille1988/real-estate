<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\ImageStoreData;
use App\Enums\ImageFormatEnum;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

final class ImageStoreRequest extends FormRequest
{
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'images.*.file.max' => 'Image must not be greater than 2MB.',
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'property' => ['required', 'string', Rule::exists(Property::class, 'uuid')],
            'images' => ['required', 'array', 'between:1,30'],
            'images.*.file' => ['required', File::types(ImageFormatEnum::values())->max('2mb')],
            'images.*.is_default' => ['required', 'boolean'],
        ];
    }

    public function toData(): ImageStoreData
    {
        $validated = $this->safe();

        return ImageStoreData::from([
            'property' => $validated->string('property')->toString(),
            'images' => $validated->array('images'),
        ]);
    }
}
