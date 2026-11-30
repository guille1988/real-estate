<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\ImageStoreData;
use App\Data\Admin\UploadedImageData;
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
            'images.*.file.max' => 'The :ordinal-position image must not be greater than 2MB.',
            'images.*.file.dimensions' => 'The :ordinal-position image must not be larger than 6000 × 6000 pixels.',
        ];
    }

    /**
     * The names the messages give to the fields of a list: each one says which item it is about.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'images.*.file' => ':ordinal-position image',
            'images.*.is_default' => 'default option of the :ordinal-position image',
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
            'images.*.file' => [
                'required',
                File::types(ImageFormatEnum::values())->max('2mb'),
                Rule::dimensions()
                    ->maxWidth(6000)
                    ->maxHeight(6000),
            ],
            'images.*.is_default' => ['required', 'boolean'],
        ];
    }

    public function toData(): ImageStoreData
    {
        $validated = $this->safe();

        return ImageStoreData::from([
            'property' => $validated->string('property')->toString(),
            /*
             * A form with files travels as form data, where a boolean arrives as "1" or "0";
             * request()->boolean() turns it back into a real one.
             */
            'images' => collect($validated->array('images'))
                ->keys()
                ->map(fn (int|string $index): UploadedImageData => UploadedImageData::from([
                    'file' => $this->file("images.$index.file"),
                    'is_default' => $this->boolean("images.$index.is_default"),
                ])),
        ]);
    }
}
