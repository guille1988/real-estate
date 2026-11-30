<?php

declare(strict_types=1);

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;

it('shows the login page.', function (): void {
    $this->get(route('admin.login.create'))
        ->assertOk();
});

it('logs in successfully with valid credentials and redirects to dashboard.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => config()->string('admin.credentials.password'),
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('fails to login with invalid credentials and returns back with errors keeping old email.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->from(route('admin.login.create'))
        ->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'invalid-password',
        ])
        ->assertRedirect(route('admin.login.create'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs out and redirects to login page.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->delete(route('admin.login.destroy'))
        ->assertRedirect(route('admin.login.create'));

    $this->assertGuest();
});

it('does not log in a user who is not an administrator, even with the right password.', function (): void {
    $user = User::factory()
        ->create(['password' => 'a-valid-password']);

    $this->from(route('admin.login.create'))
        ->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'a-valid-password',
        ])
        ->assertRedirect(route('admin.login.create'))
        ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);

    $this->assertGuest();
});

it('tells the browser to visit horizon as a whole page when that is where the administrator was going.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->withSession(['url.intended' => route('horizon.index')])
        ->withHeaders(['X-Inertia' => 'true'])
        ->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => config()->string('admin.credentials.password'),
        ])
        ->assertConflict()
        ->assertHeader('X-Inertia-Location', route('horizon.index'));

    $this->assertAuthenticatedAs($user);
});

it('redirects to the page of the panel the administrator was going to.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->withSession(['url.intended' => route('admin.properties.index')])
        ->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => config()->string('admin.credentials.password'),
        ])
        ->assertRedirect(route('admin.properties.index'));
});

it('answers an email nobody has with the same message as a wrong password.', function (): void {
    $this->from(route('admin.login.create'))
        ->post(route('admin.login.store'), [
            'email' => 'nobody@example.com',
            'password' => 'any-password',
        ])
        ->assertRedirect(route('admin.login.create'))
        ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);
});

it('refuses the sixth attempt of a minute for the same email and says how long to wait.', function (): void {
    $this->freezeTime();

    $attempt = fn () => $this->from(route('admin.login.create'))->post(route('admin.login.store'), [
        'email' => 'admin@example.com',
        'password' => 'a-wrong-password',
    ]);

    collect(range(1, 5))
        ->each(fn (): TestResponse => $attempt()->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']));

    $attempt()
        ->assertRedirect(route('admin.login.create'))
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 60 seconds.']);
});

it('keeps the plain answer of the throttle for a page that is only read.', function (): void {
    Route::middleware(['web', ThrottleRequests::with(maxAttempts: 1)])
        ->get('read-too-often', fn (): string => 'read');

    $this->get('read-too-often')
        ->assertOk();

    $this->get('read-too-often')
        ->assertTooManyRequests();
});

it('keeps counting the attempts of each email apart.', function (): void {
    collect(range(1, 5))
        ->each(fn (): TestResponse => $this->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'a-wrong-password']));

    $this->post(route('admin.login.store'), ['email' => 'another@example.com', 'password' => 'a-wrong-password'])
        ->assertRedirect();
});

it('keeps refusing the attempts of an email after the administrator opens an unread message.', function (): void {
    $this->freezeTime();

    $administrator = User::factory()
        ->admin()
        ->create();

    $message = ContactMessage::factory()
        ->create(['read_at' => null]);

    collect(range(1, 5))
        ->each(fn (): TestResponse => $this->post(route('admin.login.store'), ['email' => 'intruder@example.com', 'password' => 'a-wrong-password']));

    $this->actingAs($administrator)
        ->get(route('admin.contact-messages.show', $message->uuid))
        ->assertOk();

    auth()->logout();

    $this->from(route('admin.login.create'))
        ->post(route('admin.login.store'), ['email' => 'intruder@example.com', 'password' => 'a-wrong-password'])
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 60 seconds.']);
});
