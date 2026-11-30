<?php

declare(strict_types=1);

use App\Data\AdminCredentialsData;
use App\Exceptions\MissingAdministratorCredentialsException;

it('refuses to build the credentials of the administrator while the environment lacks one of them', function (string $key, string $value): void {
    config()->set("admin.credentials.$key", $value);

    expect(fn (): AdminCredentialsData => AdminCredentialsData::fromConfig())
        ->toThrow(MissingAdministratorCredentialsException::class);
})->with([
    'no email' => ['email', ''],
    'an email of spaces' => ['email', '   '],
    'no password' => ['password', ''],
    'a password of spaces' => ['password', '   '],
]);
