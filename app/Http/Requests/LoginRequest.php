<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\LoginData;
use Illuminate\Foundation\Http\FormRequest;

final class LoginRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'between:7,200'],
            'password' => ['required', 'string'],
        ];
    }

    public function toData(): LoginData
    {
        $validated = $this->safe();

        return LoginData::from([
            'email' => $validated->string('email')->toString(),
            'password' => $validated->string('password')->toString(),
        ]);
    }
}
