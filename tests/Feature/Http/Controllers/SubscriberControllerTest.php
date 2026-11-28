<?php

declare(strict_types=1);

use App\Models\Subscriber;

it('subscribes.', function (string $email): void {
    $this->post(route('subscribers'), ['email' => $email])
        ->assertRedirect();

    expect(Subscriber::query()->count())
        ->toBe(1);
})->with([fake()->unique()->safeEmail()]);

it('answers a second subscription of the same email as the first one, and keeps one subscriber.', function (): void {
    $this->post(route('subscribers'), ['email' => 'ada@example.com'])
        ->assertSessionHasNoErrors();

    $this->travel(2)->seconds();

    $this->post(route('subscribers'), ['email' => 'ada@example.com'])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(Subscriber::query()->where('email', 'ada@example.com')->count())->toBe(1);
});

it('rejects an email longer than two hundred characters.', function (): void {
    $email = str('a')
        ->repeat(189)
        ->append('@example.com')
        ->toString();

    $this->post(route('subscribers'), ['email' => $email])
        ->assertSessionHasErrors('email');

    expect(Subscriber::query()->count())->toBe(0);
});

it('asks to wait when the form is sent twice in a second.', function (): void {
    $this->freezeTime();

    $this->post(route('subscribers'), ['email' => 'ada@example.com']);

    $this->from(route('home'))
        ->post(route('subscribers'), ['email' => 'grace@example.com'])
        ->assertRedirect(route('home'))
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 1 second.']);

    expect(Subscriber::query()->count())->toBe(1);
});
