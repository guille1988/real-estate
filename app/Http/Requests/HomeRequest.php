<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\HomeData;
use Illuminate\Foundation\Http\FormRequest;

final class HomeRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'digits_between:1,100'],
        ];
    }

    public function toData(): HomeData
    {
        $validated = $this->safe();

        return HomeData::from([
            'page' => $validated->filled('page')
                ? $validated->integer('page')
                : null,
        ]);
    }
}
