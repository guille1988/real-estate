<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\InquiryIndexData;
use App\Enums\InquirySortEnum;
use App\Enums\PaginationDirectionEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class InquiryIndexRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'read' => ['nullable', 'boolean'],
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
            'search' => ['nullable', 'string', 'between:1,200'],
            'sort' => ['nullable', 'string', Rule::in(InquirySortEnum::frontendValues())],
            'direction' => ['nullable', 'string', Rule::in(PaginationDirectionEnum::frontendValues())],
        ];
    }

    public function toData(): InquiryIndexData
    {
        $validated = $this->safe();

        return InquiryIndexData::from([
            'read' => $validated->filled('read')
                ? $validated->boolean('read')
                : null,
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
            'search' => $validated->filled('search')
                ? $validated->string('search')->toString()
                : null,
            'sort' => $validated->filled('sort')
                ? InquirySortEnum::fromFrontend($validated->string('sort')->toString())
                : null,
            'direction' => $validated->filled('direction')
                ? PaginationDirectionEnum::fromFrontend($validated->string('direction')->toString())
                : null,
        ]);
    }
}
