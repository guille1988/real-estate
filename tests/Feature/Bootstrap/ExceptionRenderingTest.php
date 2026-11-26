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
