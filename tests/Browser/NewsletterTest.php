<?php

declare(strict_types=1);

use App\Models\Subscriber;

it('subscribes a visitor to the newsletter from the footer', function (): void {
    visit(route('about'))
        ->type('input[name="email"]', 'ada@example.com')
        ->click('button[aria-label="Subscribe to the newsletter"]')
        ->assertSee('Thanks for subscribing!')
        ->assertNoJavaScriptErrors();

    expect(Subscriber::query()->sole()->email)->toBe('ada@example.com');
});
