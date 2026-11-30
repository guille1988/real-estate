<?php

declare(strict_types=1);

use App\Rules\TurnstileRule;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\StrayRequestException;
use Illuminate\Support\Facades\Http;

it('accepts a token that Cloudflare confirms, sending it with the secret and the address of the visitor', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $validator = validator(['captcha_token' => 'a-token'], ['captcha_token' => [app(TurnstileRule::class)]]);

    expect($validator->passes())->toBeTrue();

    Http::assertSent(function (Request $request): bool {
        return $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
            && $request->data() === [
                'secret' => config()->string('services.turnstile.secret_key'),
                'response' => 'a-token',
                'remoteip' => '127.0.0.1',
            ];
    });
});

it('refuses a token that Cloudflare does not confirm', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

    $validator = validator(['captcha_token' => 'a-token'], ['captcha_token' => [app(TurnstileRule::class)]]);

    expect($validator->errors()->first('captcha_token'))->toBe(__('captcha.failed'));
});

it('refuses the token and says to try again later when Cloudflare does not answer', function (mixed $cloudflare): void {
    Http::fake(['challenges.cloudflare.com/*' => $cloudflare]);

    $validator = validator(['captcha_token' => 'a-token'], ['captcha_token' => [app(TurnstileRule::class)]]);

    expect($validator->errors()->first('captcha_token'))->toBe(__('captcha.unavailable'));
})->with([
    'it fails with an error' => fn (): mixed => Http::response(status: 500),
    'it cannot be reached' => fn (): mixed => Http::failedConnection(),
]);

it('lets any other failure of the request through, so a test that forgets to fake Cloudflare fails', function (): void {
    $validator = validator(['captcha_token' => 'a-token'], ['captcha_token' => [app(TurnstileRule::class)]]);

    expect(fn (): bool => $validator->passes())->toThrow(StrayRequestException::class);
});

it('refuses a missing token without asking Cloudflare', function (mixed $token): void {
    Http::fake();

    $validator = validator(['captcha_token' => $token], ['captcha_token' => [app(TurnstileRule::class)]]);

    expect($validator->errors()->first('captcha_token'))->toBe(__('captcha.failed'));

    Http::assertNothingSent();
})->with([
    'an empty token' => [''],
    'no token at all' => [null],
    'a token that is not text' => [['a-token']],
]);
