<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\ContactIndexData;
use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSortEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PaginationDirectionEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ContactIndexRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'read' => ['nullable', 'boolean'],
            'inquiry_type' => ['nullable', 'string', Rule::in(ContactMessageInquiryTypeEnum::frontendValues())],
            'source' => ['nullable', 'string', Rule::in(ContactMessageSourceEnum::frontendValues())],
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
            'search' => ['nullable', 'string', 'between:1,200'],
            'sort' => ['nullable', 'string', Rule::in(ContactMessageSortEnum::frontendValues())],
            'direction' => ['nullable', 'string', Rule::in(PaginationDirectionEnum::frontendValues())],
        ];
    }

    public function toData(): ContactIndexData
    {
        $validated = $this->safe();

        return ContactIndexData::from([
            'read' => $validated->filled('read')
                ? $validated->boolean('read')
                : null,
            'inquiry_type' => $validated->filled('inquiry_type')
                ? ContactMessageInquiryTypeEnum::fromFrontend($validated->string('inquiry_type')->toString())
                : null,
            'source' => $validated->filled('source')
                ? ContactMessageSourceEnum::fromFrontend($validated->string('source')->toString())
                : null,
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
            'search' => $validated->filled('search')
                ? $validated->string('search')->toString()
                : null,
            'sort' => $validated->filled('sort')
                ? ContactMessageSortEnum::fromFrontend($validated->string('sort')->toString())
                : null,
            'direction' => $validated->filled('direction')
                ? PaginationDirectionEnum::fromFrontend($validated->string('direction')->toString())
                : null,
        ]);
    }
}
