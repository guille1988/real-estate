<?php

declare(strict_types=1);

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;

it('sends a form whose page expired back to where it was, with the reason among its errors.', function (): void {
    Route::middleware('web')
        ->post('expired-form', fn (): never => throw new TokenMismatchException());

    $this->from(route('contact.index'))
        ->post('expired-form')
        ->assertRedirect(route('contact.index'))
        ->assertSessionHasErrors(['email' => 'The page expired, please try again.']);
});

it('tells a form sent twice in a second to wait one second, in the singular.', function (): void {
    $this->freezeTime();

    $this->post(route('contact.store'));

    $this->from(route('contact.index'))
        ->post(route('contact.store'))
        ->assertRedirect(route('contact.index'))
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 1 second.']);
});
