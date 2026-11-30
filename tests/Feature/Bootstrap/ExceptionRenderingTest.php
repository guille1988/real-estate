<?php

declare(strict_types=1);

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use Symfony\Component\HttpFoundation\Response;

use function Pest\Laravel\freezeTime;
use function Pest\Laravel\from;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\postJson;

it('sends a form whose page expired back to where it was, with the reason among its errors', function (): void {
    Route::middleware('web')
        ->post('expired-form', fn (): never => throw new TokenMismatchException());

    from(route('contact.index'))
        ->post('expired-form')
        ->assertRedirect(route('contact.index'))
        ->assertSessionHasErrors(['email' => 'The page expired, please try again.']);
});

it('tells a form sent twice in a second to wait one second, in the singular', function (): void {
    freezeTime();

    post(route('contact.store'));

    from(route('contact.index'))
        ->post(route('contact.store'))
        ->assertRedirect(route('contact.index'))
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 1 second.']);
});

it('answers a form sent too often as JSON with the same error, as JSON, instead of a redirect read as a success', function (): void {
    freezeTime();

    postJson(route('contact.store'));

    postJson(route('contact.store'))
        ->assertUnprocessable()
        ->assertJsonPath('errors.email.0', 'Too many attempts. Please try again in 1 second.');
});

it('names the error page in production after the error, the way HTTP names it', function (int $status): void {
    app()->detectEnvironment(fn (): string => 'production');

    Route::middleware('web')
        ->get('failing-page', fn (): never => abort($status));

    $text = collect(Response::$statusTexts)->get($status);
    $name = config()->string('app.name');

    get('failing-page')
        ->assertStatus($status)
        ->assertInertia(function (Assert $page) use ($text, $name): void {
            $page->where('head', function (Collection $head) use ($text, $name): bool {
                return $head->contains("<title data-inertia=\"title\">$text - $name</title>");
            });
        });
})->with([
    'forbidden' => [Response::HTTP_FORBIDDEN],
    'not found' => [Response::HTTP_NOT_FOUND],
    'server error' => [Response::HTTP_INTERNAL_SERVER_ERROR],
    'service unavailable' => [Response::HTTP_SERVICE_UNAVAILABLE],
]);
