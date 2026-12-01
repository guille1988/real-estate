<?php

declare(strict_types=1);

use App\Enums\CookieEnum;
use App\Enums\LocaleEnum;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\put;

it('saves the language an administrator picks for the panel, and leaves the one of the public site alone', function (LocaleEnum $locale): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->from(route('admin.dashboard'))
        ->put(route('admin.locale.update'), ['locale' => $locale->toFrontend()])
        ->assertRedirect(route('admin.dashboard'))
        ->assertCookieMissing(CookieEnum::Locale->toFrontend());

    expect($administrator->refresh()->locale)->toBe($locale);
})->with(LocaleEnum::cases());

it('changes only the language of the administrator who picks it', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    $otherAdministrator = User::factory()
        ->create(['is_admin' => true]);

    actingAs($administrator)
        ->put(route('admin.locale.update'), ['locale' => LocaleEnum::Spanish->toFrontend()]);

    expect($otherAdministrator->refresh()->locale)->toBeNull();
});

it('rejects a language the panel does not have', function (mixed $locale): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->put(route('admin.locale.update'), ['locale' => $locale])
        ->assertSessionHasErrors('locale');

    expect($administrator->refresh()->locale)->toBeNull();
})->with([
    'a language the panel does not have' => ['de'],
    'an empty text' => [''],
    'nothing' => [null],
    'a number' => [1],
]);

it('sends a guest to the login instead of saving a language', function (): void {
    put(route('admin.locale.update'), ['locale' => LocaleEnum::Spanish->toFrontend()])
        ->assertRedirect(route('admin.login.create'));
});
