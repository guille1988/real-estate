<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\PricingDetailIndexData;
use App\Enums\PaginationDirectionEnum;
use App\Enums\PricingDetailCategoryEnum;
use App\Enums\PricingDetailSortEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class PricingDetailIndexRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
            'search' => ['nullable', 'string', 'between:1,200'],
            'sort' => ['nullable', 'string', Rule::in(PricingDetailSortEnum::frontendValues())],
            'direction' => ['nullable', 'string', Rule::in(PaginationDirectionEnum::frontendValues())],
            'category' => ['nullable', Rule::in(PricingDetailCategoryEnum::frontendValues())],
        ];
    }

    public function toData(): PricingDetailIndexData
    {
        $validated = $this->safe();

        return PricingDetailIndexData::from([
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
            'search' => $validated->filled('search')
                ? $validated->string('search')->toString()
                : null,
            'sort' => $validated->filled('sort')
                ? PricingDetailSortEnum::fromFrontend($validated->string('sort')->toString())
                : null,
            'direction' => $validated->filled('direction')
                ? PaginationDirectionEnum::fromFrontend($validated->string('direction')->toString())
                : null,
            'category' => $validated->filled('category')
                ? PricingDetailCategoryEnum::fromFrontend($validated->string('category')->toString())
                : null,
        ]);
    }
}
