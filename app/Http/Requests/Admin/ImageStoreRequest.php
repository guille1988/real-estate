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
            'images' => collect($validated->array('images'))
                ->keys()
                ->map(fn (int|string $index): UploadedImageData => UploadedImageData::from([
                    'file' => $this->file("images.$index.file"),
                    'is_default' => $this->boolean("images.$index.is_default"),
                ])),
        ]);
    }
}
