<?php

declare(strict_types=1);

use App\Enums\CookieEnum;
use App\Enums\LocaleEnum;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use Symfony\Component\HttpFoundation\Response;

use function Pest\Laravel\freezeTime;
use function Pest\Laravel\from;
use function Pest\Laravel\post;
use function Pest\Laravel\postJson;
use function Pest\Laravel\withUnencryptedCookie;

it('sends a form whose page expired back to where it was, with the reason among its errors', function (): void {
    Route::middleware('web')
        ->post('expired-form', fn (): never => throw new TokenMismatchException());

    from(route('contact.index'))
        ->post('expired-form')
        ->assertRedirect(route('contact.index'))
        ->assertSessionHasErrors(['email' => __('auth.page_expired')]);
});

it('tells a form sent twice in a second to wait one second, in the singular', function (): void {
    freezeTime();

    post(route('contact.store'));

    from(route('contact.index'))
        ->post(route('contact.store'))
        ->assertRedirect(route('contact.index'))
        ->assertSessionHasErrors(['email' => trans_choice('auth.too_many_attempts', 1, ['seconds' => 1])]);
});

it('answers a form sent too often as JSON with the same error, as JSON, instead of a redirect read as a success', function (): void {
    freezeTime();

    postJson(route('contact.store'));

    postJson(route('contact.store'))
        ->assertUnprocessable()
        ->assertJsonPath('errors.email.0', trans_choice('auth.too_many_attempts', 1, ['seconds' => 1]));
});

it('names the error page in production after the error, in the language of the visitor', function (int $status, LocaleEnum $locale): void {
    app()->detectEnvironment(fn (): string => 'production');

    Route::middleware('web')
        ->get('failing-page', fn (): never => abort($status));

    $text = __("errors.$status.title", locale: $locale->value);
    $name = config()->string('app.name');

    withUnencryptedCookie(CookieEnum::Locale->toFrontend(), $locale->toFrontend())
        ->get('failing-page')
        ->assertStatus($status)
        ->assertInertia(function (Assert $page) use ($text, $name, $locale): void {
            $page->where('locale', $locale->toFrontend())
                ->where('head', function (Collection $head) use ($text, $name): bool {
                    return $head->contains("<title data-inertia=\"title\">$text - $name</title>");
                });
        });
})->with([
    'forbidden' => [Response::HTTP_FORBIDDEN],
    'not found' => [Response::HTTP_NOT_FOUND],
    'server error' => [Response::HTTP_INTERNAL_SERVER_ERROR],
    'service unavailable' => [Response::HTTP_SERVICE_UNAVAILABLE],
])->with([
    'english' => [LocaleEnum::English],
    'spanish' => [LocaleEnum::Spanish],
]);

it('shows the error page of an address that matches no route in the language of the visitor', function (): void {
    app()->detectEnvironment(fn (): string => 'production');

    withUnencryptedCookie(CookieEnum::Locale->toFrontend(), LocaleEnum::French->toFrontend())
        ->get('an-address-that-does-not-exist')
        ->assertNotFound()
        ->assertInertia(fn (Assert $page): Assert => $page->where('locale', LocaleEnum::French->toFrontend()));
});
