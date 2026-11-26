<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Admin\SubscriberIndexData;
use App\Enums\PaginationDirectionEnum;
use App\Enums\SubscriberSortEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SubscriberIndexRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
            'search' => ['nullable', 'string', 'between:1,200'],
            'sort' => ['nullable', 'string', Rule::in(SubscriberSortEnum::frontendValues())],
            'direction' => ['nullable', 'string', Rule::in(PaginationDirectionEnum::frontendValues())],
        ];
    }

    public function toData(): SubscriberIndexData
    {
        $validated = $this->safe();

        return SubscriberIndexData::from([
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
            'search' => $validated->filled('search')
                ? $validated->string('search')->toString()
                : null,
            'sort' => $validated->filled('sort')
                ? SubscriberSortEnum::fromFrontend($validated->string('sort')->toString())
                : null,
            'direction' => $validated->filled('direction')
                ? PaginationDirectionEnum::fromFrontend($validated->string('direction')->toString())
                : null,
        ]);
    }
}
