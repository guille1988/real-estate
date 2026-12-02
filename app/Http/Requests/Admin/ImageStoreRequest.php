<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\ImageStoreData;
use App\Data\Admin\UploadedImageData;
use App\Enums\ImageFormatEnum;
use App\Models\Property;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Validator;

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

    /**
     * @return array<int, Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $validated = $validator->safe();

                $defaultImages = $validated->collect('images')
                    ->keys()
                    ->filter(fn (int|string $index): bool => $validated->boolean("images.$index.is_default"));

                if ($defaultImages->count() > 1) {
                    $validator->errors()->add('images', __('validation.custom.images.single_default'));
                }
            },
        ];
    }

    public function toData(): ImageStoreData
    {
        $validated = $this->safe();

        return ImageStoreData::from([
            'property' => $validated->string('property')->toString(),
            'images' => $validated->collect('images')
                ->keys()
                ->map(fn (int|string $index): UploadedImageData => UploadedImageData::from([
                    'file' => $validated->file("images.$index.file"),
                    'is_default' => $validated->boolean("images.$index.is_default"),
                ])),
        ]);
    }
}
