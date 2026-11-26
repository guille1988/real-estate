<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\ImageData;
use App\Enums\ImageSortEnum;
use App\Enums\PaginationDirectionEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ImageRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
            'search' => ['nullable', 'string', 'between:1,200'],
            'sort' => ['nullable', 'string', Rule::in(ImageSortEnum::frontendValues())],
            'direction' => ['nullable', 'string', Rule::in(PaginationDirectionEnum::frontendValues())],
            'is_default' => ['nullable', 'boolean'],
        ];
    }

    public function toData(): ImageData
    {
        $validated = $this->safe();

        return ImageData::from([
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
            'search' => $validated->filled('search')
                ? $validated->string('search')->toString()
                : null,
            'sort' => $validated->filled('sort')
                ? ImageSortEnum::fromFrontend($validated->string('sort')->toString())
                : null,
            'direction' => $validated->filled('direction')
                ? PaginationDirectionEnum::fromFrontend($validated->string('direction')->toString())
                : null,
            'is_default' => $validated->filled('is_default')
                ? $validated->boolean('is_default')
                : null,
        ]);
    }
}
