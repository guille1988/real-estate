<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Translation\PotentiallyTranslatedString;

final class TurnstileRule implements ValidationRule
{
    // A missing token is answered with the same message as a refused one, so the rule also runs on an empty field.
    public bool $implicit = true;

    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            $fail('captcha.failed')->translate();

            return;
        }

        // When Cloudflare does not answer, nobody passes unchecked, and the person is told to try again later.
        try {
            $verification = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config()->string('services.turnstile.secret_key'),
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (ConnectionException) {
            $fail('captcha.unavailable')->translate();

            return;
        }

        if ($verification->serverError()) {
            $fail('captcha.unavailable')->translate();

            return;
        }

        if ($verification->json('success') !== true) {
            $fail('captcha.failed')->translate();
        }
    }
}
