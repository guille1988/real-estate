<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\ProfileData;
use App\Enums\ImageFormatEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;

final class ProfileRequest extends FormRequest
{
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'thumbnail.dimensions' => 'The thumbnail must not be larger than 6000 × 6000 pixels.',
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'between:2,100'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', 'different:current_password', Password::defaults()],
            'thumbnail' => [
                'nullable',
                File::types(ImageFormatEnum::values())->max('2mb'),
                Rule::dimensions()
                    ->maxWidth(6000)
                    ->maxHeight(6000),
            ],
        ];
    }

    public function toData(): ProfileData
    {
        $validated = $this->safe();

        return ProfileData::from([
            'name' => $validated->string('name')->toString(),
            'password' => $validated->filled('password')
                ? $validated->string('password')->toString()
                : null,
            'thumbnail' => $this->file('thumbnail'),
        ]);
    }
}
