<?php

declare(strict_types=1);

namespace App\Data;

use SensitiveParameter;

final readonly class LoginData extends AbstractData
{
    public function __construct(
        public string $email,
        #[SensitiveParameter] public string $password,
    ) {}

    /**
     * The user these credentials may sign in as: only an administrator enters the panel.
     *
     * @return array{email: string, password: string, is_admin: true}
     */
    public function toUser(): array
    {
        return [
            'email' => $this->email,
            'password' => $this->password,
            'is_admin' => true,
        ];
    }
}
