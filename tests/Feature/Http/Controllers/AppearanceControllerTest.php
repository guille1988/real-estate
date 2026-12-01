<?php

declare(strict_types=1);

use App\Enums\AppearanceEnum;
use App\Enums\CookieEnum;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\from;
use function Pest\Laravel\put;

it('keeps the appearance a visitor picks in a cookie the next requests read as it is', function (AppearanceEnum $appearance): void {
    from(route('about'))
        ->put(route('appearance.update'), ['appearance' => $appearance->toFrontend()])
        ->assertRedirect(route('about'))
        ->assertPlainCookie(CookieEnum::Appearance->toFrontend(), $appearance->toFrontend());
})->with(AppearanceEnum::cases());

it('rejects an appearance the site does not have', function (mixed $appearance): void {
    put(route('appearance.update'), ['appearance' => $appearance])
        ->assertSessionHasErrors('appearance')
        ->assertCookieMissing(CookieEnum::Appearance->toFrontend());
})->with([
    'an appearance the site does not have' => ['sepia'],
    'an empty text' => [''],
    'nothing' => [null],
    'a number' => [1],
]);

it('leaves alone the appearance an administrator saved for the panel', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['appearance' => AppearanceEnum::Light]);

    actingAs($administrator)
        ->put(route('appearance.update'), ['appearance' => AppearanceEnum::Dark->toFrontend()]);

    expect($administrator->refresh()->appearance)->toBe(AppearanceEnum::Light);
});
