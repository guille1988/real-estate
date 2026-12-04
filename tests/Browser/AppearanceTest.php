<?php

declare(strict_types=1);

use App\Enums\AppearanceEnum;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('follows the appearance of the system while the visitor picks none', function (): void {
    $isDark = "document.documentElement.classList.contains('dark')";

    $darkPage = visit(route('home'))->inDarkMode();
    $lightPage = visit(route('home'))->inLightMode();

    expect($darkPage->script($isDark))->toBeTrue()
        ->and($lightPage->script($isDark))->toBeFalse();
});

it('paints the public site in the appearance a visitor picks at once, and keeps it on the next page', function (): void {
    $isDark = "document.documentElement.classList.contains('dark')";

    /*
     * Picks an appearance from the open menu and waits until the backend has saved it, so the next
     * visit never cancels the request that keeps it.
     */
    $pickAndWait = <<<'JS'
        (appearance) => new Promise((resolve) => {
            document.addEventListener('inertia:finish', () => resolve(true), { once: true });
            document.querySelector(`[data-test="appearance-${appearance}"]`).click();
        })
        JS;

    $page = visit(route('home'))
        ->inDarkMode()
        ->click('[data-test="appearance-switcher"] button');

    $page->script('('.$pickAndWait.")('".AppearanceEnum::Light->toFrontend()."')");

    expect($page->script($isDark))->toBeFalse();

    $page->navigate(route('about'))
        ->assertSee(__('layout.nav.services'))
        ->assertNoJavaScriptErrors();

    expect($page->script($isDark))->toBeFalse();
});

it('repaints the first page on a change of the system only when it follows the system', function (AppearanceEnum $saved, bool $darkAfterLight, bool $darkAfterDark): void {
    /*
     * Loads the page about as the first page of a frame whose theme of the system the test controls:
     * the frame gets a matchMedia() of its own before the app starts, and the test tells it when the
     * system turns light and then dark again, saying each time whether the page is painted dark.
     */
    $firstPageWithControlledSystem = <<<'JS'
        (url) => fetch(url).then((response) => response.text()).then((html) => new Promise((resolve) => {
            const controlledSystem = `<script>
                const listeners = [];
                window.systemIsDark = true;
                window.matchMedia = (query) => ({
                    get matches() { return window.systemIsDark; },
                    media: query,
                    addEventListener: (type, listener) => listeners.push(listener),
                    removeEventListener: () => {},
                });
                window.changeSystem = (dark) => {
                    window.systemIsDark = dark;
                    listeners.forEach((listener) => listener());
                };
            <\/script>`;
            const frame = document.createElement('iframe');

            frame.srcdoc = html.replace('<head>', '<head>' + controlledSystem);
            frame.addEventListener('load', () => {
                const frameWindow = frame.contentWindow;
                const isDark = () => frameWindow.document.documentElement.classList.contains('dark');

                const waitForApp = () => {
                    if (!frameWindow.document.querySelector('header')) {
                        return setTimeout(waitForApp, 50);
                    }

                    frameWindow.changeSystem(false);
                    const afterLight = isDark();

                    frameWindow.changeSystem(true);
                    resolve({ afterLight, afterDark: isDark() });
                };

                waitForApp();
            });
            document.body.appendChild(frame);
        }))
        JS;

    $page = visit(route('home'))
        ->inDarkMode()
        ->assertSee(__('layout.nav.about'));

    $page->script("document.cookie = 'preferredAppearance={$saved->toFrontend()}; path=/'");

    // Pest changes the theme of the system only when it opens a page, so the page runs in a frame whose system the test controls.
    $result = $page->script('('.$firstPageWithControlledSystem.")('".route('about', absolute: false)."')");

    expect($result)->toBe(['afterLight' => $darkAfterLight, 'afterDark' => $darkAfterDark]);
})->with([
    'picked light' => [AppearanceEnum::Light, false, false],
    'follows the system' => [AppearanceEnum::System, false, true],
]);

it('paints the panel in the appearance its administrator picks, and leaves the public site in its own', function (): void {
    $isDark = "document.documentElement.classList.contains('dark')";

    /*
     * Picks an appearance from the open menu and waits until the backend has saved it, so the next
     * visit never cancels the request that keeps it.
     */
    $pickAndWait = <<<'JS'
        (appearance) => new Promise((resolve) => {
            document.addEventListener('inertia:finish', () => resolve(true), { once: true });
            document.querySelector(`[data-test="appearance-${appearance}"]`).click();
        })
        JS;

    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator);

    $page = visit(route('admin.dashboard'))
        ->inLightMode()
        ->click('[data-test="appearance-switcher"] button');

    $page->script('('.$pickAndWait.")('".AppearanceEnum::Dark->toFrontend()."')");

    expect($page->script($isDark))->toBeTrue();

    $page->navigate(route('home'))
        ->assertSee(__('layout.nav.about'))
        ->assertNoJavaScriptErrors();

    expect($page->script($isDark))->toBeFalse()
        ->and($administrator->refresh()->appearance)->toBe(AppearanceEnum::Dark);
});

it('lets the person on the login of the panel pick an appearance, kept like the one of the public site until someone signs in', function (): void {
    $isDark = "document.documentElement.classList.contains('dark')";

    /*
     * Picks an appearance from the open menu and waits until the backend has saved it, so the next
     * visit never cancels the request that keeps it.
     */
    $pickAndWait = <<<'JS'
        (appearance) => new Promise((resolve) => {
            document.addEventListener('inertia:finish', () => resolve(true), { once: true });
            document.querySelector(`[data-test="appearance-${appearance}"]`).click();
        })
        JS;

    $page = visit(route('admin.login.create'))
        ->inLightMode()
        ->click('[data-test="appearance-switcher"] button');

    $page->script('('.$pickAndWait.")('".AppearanceEnum::Dark->toFrontend()."')");

    expect($page->script($isDark))->toBeTrue();

    $page->navigate(route('home'))
        ->assertSee(__('layout.nav.about'))
        ->assertNoJavaScriptErrors();

    expect($page->script($isDark))->toBeTrue();
});
