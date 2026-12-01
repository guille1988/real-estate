<?php

declare(strict_types=1);

use App\Enums\LocaleEnum;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('shows the public site in the language a visitor picks, and keeps it on the next page', function (): void {
    $spanish = LocaleEnum::Spanish->value;

    $page = visit(route('home'))
        ->withLocale(LocaleEnum::English->value)
        ->assertSee(__('layout.nav.about'))
        ->click('[data-test="locale-switcher"] button')
        ->click('[data-test="locale-es"]')
        ->assertSee(__('layout.nav.about', locale: $spanish));

    expect($page->script('document.documentElement.lang'))->toBe($spanish);

    $page->navigate(route('about'))
        ->assertSee(__('layout.nav.services', locale: $spanish))
        ->assertNoJavaScriptErrors();
});

it('shows the panel in the language its administrator picks, and leaves the public site in its own', function (): void {
    $french = LocaleEnum::French->value;

    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator);

    $page = visit(route('admin.dashboard'))
        ->withLocale(LocaleEnum::English->value)
        ->click('[data-test="locale-switcher"] button')
        ->click('[data-test="locale-fr"]')
        ->assertSee(__('admin.sidebar.properties', locale: $french));

    expect($page->script('document.documentElement.lang'))->toBe($french);

    $page->navigate(route('home'))
        ->assertSee(__('layout.nav.about'))
        ->assertNoJavaScriptErrors();

    expect($administrator->refresh()->locale)->toBe(LocaleEnum::French);
});
