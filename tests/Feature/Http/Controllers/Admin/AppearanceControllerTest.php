<?php

declare(strict_types=1);

use App\Enums\AppearanceEnum;
use App\Enums\CookieEnum;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\put;

it('saves the appearance an administrator picks for the panel, and leaves the one of the public site alone', function (AppearanceEnum $appearance): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->from(route('admin.dashboard'))
        ->put(route('admin.appearance.update'), ['appearance' => $appearance->toFrontend()])
        ->assertRedirect(route('admin.dashboard'))
        ->assertCookieMissing(CookieEnum::Appearance->toFrontend());

    expect($administrator->refresh()->appearance)->toBe($appearance);
})->with(AppearanceEnum::cases());

it('changes only the appearance of the administrator who picks it', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    $otherAdministrator = User::factory()
        ->create(['is_admin' => true]);

    actingAs($administrator)
        ->put(route('admin.appearance.update'), ['appearance' => AppearanceEnum::Dark->toFrontend()]);

    expect($otherAdministrator->refresh()->appearance)->toBeNull();
});

it('rejects an appearance the panel does not have', function (mixed $appearance): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->put(route('admin.appearance.update'), ['appearance' => $appearance])
        ->assertSessionHasErrors('appearance');

    expect($administrator->refresh()->appearance)->toBeNull();
})->with([
    'an appearance the panel does not have' => ['sepia'],
    'an empty text' => [''],
    'nothing' => [null],
    'a number' => [1],
]);

it('sends a guest to the login instead of saving an appearance', function (): void {
    put(route('admin.appearance.update'), ['appearance' => AppearanceEnum::Dark->toFrontend()])
        ->assertRedirect(route('admin.login.create'));
});
