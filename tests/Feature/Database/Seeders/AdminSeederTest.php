<?php

declare(strict_types=1);

use App\Exceptions\AdministratorEmailTakenException;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\seed;

it('creates the administrator from the configured credentials', function (): void {
    seed(AdminSeeder::class);

    $administrator = User::query()->sole();

    expect($administrator->email)->toBe('admin@example.com')
        ->and($administrator->isAdmin())->toBeTrue();
});

it('creates the administrator in production when the application has none', function (): void {
    app()->detectEnvironment(fn (): string => 'production');

    app()->call(AdminSeeder::class);

    $administrator = User::query()->sole();

    expect($administrator->email)->toBe('admin@example.com')
        ->and($administrator->isAdmin())->toBeTrue()
        ->and(Hash::check('a-password-only-for-tests', $administrator->password))->toBeTrue();
});

it('keeps the administrator production already has, whatever its email', function (): void {
    $existing = User::factory()
        ->admin()
        ->create(['email' => 'owner@example.com']);

    app()->detectEnvironment(fn (): string => 'production');

    app()->call(AdminSeeder::class);

    $administrator = User::query()->sole();

    expect($administrator->is($existing))->toBeTrue();
});

it('refuses to create the administrator in production when its email belongs to a user who is not one', function (): void {
    User::factory()
        ->create(['email' => 'admin@example.com']);

    app()->detectEnvironment(fn (): string => 'production');

    app()->call(AdminSeeder::class);
})->throws(AdministratorEmailTakenException::class);

it('deletes the thumbnails of the users outside production, before making the users again', function (): void {
    File::partialMock()
        ->shouldReceive('deleteDirectory')
        ->once()
        ->with(storage_path('app/public/users'))
        ->andReturnTrue();

    seed(AdminSeeder::class);

    expect(User::query()->count())->toBe(1);
});

it('never deletes a thumbnail of a user in production', function (): void {
    File::partialMock()
        ->shouldReceive('deleteDirectory')
        ->never();

    app()->detectEnvironment(fn (): string => 'production');

    app()->call(AdminSeeder::class);

    expect(User::query()->count())->toBe(1);
});
