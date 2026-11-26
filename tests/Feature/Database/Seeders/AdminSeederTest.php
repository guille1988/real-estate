<?php

declare(strict_types=1);

use App\Models\User;
use Database\Seeders\AdminSeeder;

function seedAdministratorInProduction(): void
{
    app()->detectEnvironment(fn (): string => 'production');

    app(AdminSeeder::class)->__invoke();
}

it('creates the administrator from the configured credentials.', function (): void {
    $this->seed(AdminSeeder::class);

    $administrator = User::query()->sole();

    expect($administrator->email)->toBe('admin@example.com')
        ->and($administrator->isAdmin())->toBeTrue();
});

it('creates the administrator in production when the application has none.', function (): void {
    seedAdministratorInProduction();

    $administrator = User::query()->sole();

    expect($administrator->email)->toBe('admin@example.com')
        ->and($administrator->isAdmin())->toBeTrue()
        ->and(Hash::check('a-password-only-for-tests', $administrator->password))->toBeTrue();
});

it('keeps the administrator production already has, whatever its email.', function (): void {
    $existing = User::factory()
        ->admin()
        ->create(['email' => 'owner@example.com']);

    seedAdministratorInProduction();

    expect(User::query()->sole()->is($existing))->toBeTrue();
});

it('refuses to create the administrator in production when its email belongs to a user who is not one.', function (): void {
    User::factory()
        ->create(['email' => 'admin@example.com']);

    seedAdministratorInProduction();
})->throws(RuntimeException::class, 'belongs to a user who is not one');
