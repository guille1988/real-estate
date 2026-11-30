<?php

declare(strict_types=1);

namespace App\Data;

use App\Exceptions\MissingAdministratorCredentialsException;
use SensitiveParameter;
use Throwable;

final readonly class AdminCredentialsData extends AbstractData
{
    public function __construct(
        public string $name,
        public string $email,
        #[SensitiveParameter] public string $password,
    ) {}

    /**
     * @throws Throwable
     */
    public static function fromConfig(): self
    {
        $email = config()->string('admin.credentials.email');
        $password = config()->string('admin.credentials.password');

        throw_if(blank($email) || blank($password), MissingAdministratorCredentialsException::class);

        return self::from([
            'name' => config()->string('admin.credentials.name'),
            'email' => $email,
            'password' => $password,
        ]);
    }
}
