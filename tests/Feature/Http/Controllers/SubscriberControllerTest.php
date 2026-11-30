<?php

declare(strict_types=1);

use App\Models\Subscriber;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\freezeTime;
use function Pest\Laravel\from;
use function Pest\Laravel\post;
use function Pest\Laravel\travel;

it('subscribes', function (string $email): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    post(route('subscribers'), ['email' => $email, 'captcha_token' => 'a-token'])
        ->assertRedirect();

    expect(Subscriber::query()->count())
        ->toBe(1);
})->with(['ada.lovelace@example.com']);

it('answers a second subscription of the same email as the first one, and keeps one subscriber', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    post(route('subscribers'), ['email' => 'ada@example.com', 'captcha_token' => 'a-token'])
        ->assertSessionHasNoErrors();

    travel(2)->seconds();

    post(route('subscribers'), ['email' => 'ada@example.com', 'captcha_token' => 'a-token'])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $subscribers = Subscriber::query()
        ->where('email', 'ada@example.com')
        ->count();

    expect($subscribers)->toBe(1);
});

it('rejects an email longer than two hundred characters', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $email = str('a')
        ->repeat(189)
        ->append('@example.com')
        ->toString();

    post(route('subscribers'), ['email' => $email, 'captcha_token' => 'a-token'])
        ->assertSessionHasErrors('email');

    expect(Subscriber::query()->count())->toBe(0);
});

it('asks to wait when the form is sent twice in a second', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    freezeTime();

    post(route('subscribers'), ['email' => 'ada@example.com', 'captcha_token' => 'a-token']);

    from(route('home'))
        ->post(route('subscribers'), ['email' => 'grace@example.com', 'captcha_token' => 'a-token'])
        ->assertRedirect(route('home'))
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 1 second.']);

    expect(Subscriber::query()->count())->toBe(1);
});
