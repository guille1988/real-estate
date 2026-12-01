<?php

declare(strict_types=1);

use App\Enums\CookieEnum;
use App\Enums\LocaleEnum;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\from;
use function Pest\Laravel\put;

it('keeps the language a visitor picks in a cookie the next requests read as it is', function (LocaleEnum $locale): void {
    from(route('about'))
        ->put(route('locale.update'), ['locale' => $locale->toFrontend()])
        ->assertRedirect(route('about'))
        ->assertPlainCookie(CookieEnum::Locale->toFrontend(), $locale->toFrontend());
})->with(LocaleEnum::cases());

it('rejects a language the site does not have', function (mixed $locale): void {
    put(route('locale.update'), ['locale' => $locale])
        ->assertSessionHasErrors('locale')
        ->assertCookieMissing(CookieEnum::Locale->toFrontend());
})->with([
    'a language the site does not have' => ['de'],
    'an empty text' => [''],
    'nothing' => [null],
    'a number' => [1],
]);

it('leaves alone the language an administrator saved for the panel', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['locale' => LocaleEnum::Italian]);

    actingAs($administrator)
        ->put(route('locale.update'), ['locale' => LocaleEnum::French->toFrontend()]);

    expect($administrator->refresh()->locale)->toBe(LocaleEnum::Italian);
});
