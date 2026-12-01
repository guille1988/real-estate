<?php

declare(strict_types=1);

use App\Enums\AppearanceEnum;
use App\Models\User;

use function Pest\Laravel\actingAs;

const IS_DARK = "document.documentElement.classList.contains('dark')";

/*
 * Picks an appearance from the open menu and waits until the backend has saved it, so the next
 * visit never cancels the request that keeps it.
 */
const PICK_AND_WAIT = <<<'JS'
    (appearance) => new Promise((resolve) => {
        document.addEventListener('inertia:finish', () => resolve(true), { once: true });
        document.querySelector(`[data-test="appearance-${appearance}"]`).click();
    })
    JS;

it('follows the appearance of the system while the visitor picks none', function (): void {
    $darkPage = visit(route('home'))->inDarkMode();
    $lightPage = visit(route('home'))->inLightMode();

    expect($darkPage->script(IS_DARK))->toBeTrue()
        ->and($lightPage->script(IS_DARK))->toBeFalse();
});

it('paints the public site in the appearance a visitor picks at once, and keeps it on the next page', function (): void {
    $page = visit(route('home'))
        ->inDarkMode()
        ->click('[data-test="appearance-switcher"] button');

    $page->script('('.PICK_AND_WAIT.")('".AppearanceEnum::Light->toFrontend()."')");

    expect($page->script(IS_DARK))->toBeFalse();

    $page->navigate(route('about'))
        ->assertSee(__('layout.nav.services'))
        ->assertNoJavaScriptErrors();

    expect($page->script(IS_DARK))->toBeFalse();
});

it('paints the panel in the appearance its administrator picks, and leaves the public site in its own', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator);

    $page = visit(route('admin.dashboard'))
        ->inLightMode()
        ->click('[data-test="appearance-switcher"] button');

    $page->script('('.PICK_AND_WAIT.")('".AppearanceEnum::Dark->toFrontend()."')");

    expect($page->script(IS_DARK))->toBeTrue();

    $page->navigate(route('home'))
        ->assertSee(__('layout.nav.about'))
        ->assertNoJavaScriptErrors();

    expect($page->script(IS_DARK))->toBeFalse()
        ->and($administrator->refresh()->appearance)->toBe(AppearanceEnum::Dark);
});

it('lets the person on the login of the panel pick an appearance, kept like the one of the public site until someone signs in', function (): void {
    $page = visit(route('admin.login.create'))
        ->inLightMode()
        ->click('[data-test="appearance-switcher"] button');

    $page->script('('.PICK_AND_WAIT.")('".AppearanceEnum::Dark->toFrontend()."')");

    expect($page->script(IS_DARK))->toBeTrue();

    $page->navigate(route('home'))
        ->assertSee(__('layout.nav.about'))
        ->assertNoJavaScriptErrors();

    expect($page->script(IS_DARK))->toBeTrue();
});
