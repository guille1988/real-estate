<?php

declare(strict_types=1);

namespace App\Data;

use SensitiveParameter;

final readonly class AdminCredentialsData extends AbstractData
{
    public function __construct(
        public string $name,
        public string $email,
        #[SensitiveParameter] public string $password,
    ) {}

    public static function fromConfig(): self
    {
        return self::from([
            'name' => config()->string('admin.credentials.name'),
            'email' => config()->string('admin.credentials.email'),
            'password' => config()->string('admin.credentials.password'),
        ]);
    }
}
