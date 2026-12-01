<?php

declare(strict_types=1);

use App\Models\Subscriber;
use Illuminate\Support\Facades\Http;

it('subscribes a visitor to the newsletter from the footer', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $page = visit(route('about'))
        ->type('input[name="email"]', 'ada@example.com');

    // The widget hands over its token a moment after it appears.
    $page->script(<<<'JS'
        new Promise((resolve, reject) => {
            const giveUp = setTimeout(() => reject(new Error('The captcha widget never handed over a token.')), 15000);
            const waitForToken = () => document.querySelector('footer [name="captchaToken"]').value !== ''
                ? resolve(clearTimeout(giveUp))
                : requestAnimationFrame(waitForToken);

            waitForToken();
        })
        JS);

    $page->click('button[aria-label="'.__('layout.footer.newsletter.subscribe').'"]')
        ->assertSee(__('layout.footer.newsletter.subscribed'))
        ->assertNoJavaScriptErrors();

    expect(Subscriber::query()->sole()->email)->toBe('ada@example.com');
});

it('asks a visitor again for the captcha that Cloudflare refused, and subscribes them with the new one', function (): void {
    Http::fakeSequence('challenges.cloudflare.com/*')
        ->push(['success' => false])
        ->push(['success' => true]);

    $page = visit(route('about'))
        ->type('input[name="email"]', 'ada@example.com');

    $waitForToken = <<<'JS'
        new Promise((resolve, reject) => {
            const giveUp = setTimeout(() => reject(new Error('The captcha widget never handed over a token.')), 15000);
            const waitForToken = () => document.querySelector('footer [name="captchaToken"]').value !== ''
                ? resolve(clearTimeout(giveUp))
                : requestAnimationFrame(waitForToken);

            waitForToken();
        })
        JS;

    $page->script($waitForToken);

    $page->click('button[aria-label="'.__('layout.footer.newsletter.subscribe').'"]')
        ->assertSee(__('captcha.failed'));

    expect(Subscriber::query()->count())->toBe(0);

    // A token serves one request, so the widget hands over a new one before the second try.
    $page->script($waitForToken);

    $page->click('button[aria-label="'.__('layout.footer.newsletter.subscribe').'"]')
        ->assertSee(__('layout.footer.newsletter.subscribed'))
        ->assertNoJavaScriptErrors();

    expect(Subscriber::query()->sole()->email)->toBe('ada@example.com');
});
