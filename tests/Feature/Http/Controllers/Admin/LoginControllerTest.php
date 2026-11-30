<?php

declare(strict_types=1);

use App\Exceptions\UnexpectedAuthenticatableException;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use SensitiveParameter;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\freezeTime;
use function Pest\Laravel\from;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\withoutExceptionHandling;
use function Pest\Laravel\withSession;

it('shows the login page', function (): void {
    get(route('admin.login.create'))
        ->assertOk();
});

it('logs in successfully with valid credentials and redirects to dashboard', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => config()->string('admin.credentials.password'),
    ])->assertRedirect(route('admin.dashboard'));

    assertAuthenticatedAs($user);
});

it('fails to login with invalid credentials and returns back with errors keeping old email', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    from(route('admin.login.create'))
        ->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'invalid-password',
        ])
        ->assertRedirect(route('admin.login.create'))
        ->assertSessionHasErrors('email');

    assertGuest();
});

it('logs out and redirects to login page', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->delete(route('admin.login.destroy'))
        ->assertRedirect(route('admin.login.create'));

    assertGuest();
});

it('does not log in a user who is not an administrator, even with the right password', function (): void {
    $user = User::factory()
        ->create(['password' => 'a-valid-password']);

    from(route('admin.login.create'))
        ->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'a-valid-password',
        ])
        ->assertRedirect(route('admin.login.create'))
        ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);

    assertGuest();
});

it('tells the browser to visit horizon as a whole page when that is where the administrator was going', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    withSession(['url.intended' => route('horizon.index')])
        ->withHeaders(['X-Inertia' => 'true'])
        ->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => config()->string('admin.credentials.password'),
        ])
        ->assertConflict()
        ->assertHeader('X-Inertia-Location', route('horizon.index'));

    assertAuthenticatedAs($user);
});

it('redirects to the page of the panel the administrator was going to', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    withSession(['url.intended' => route('admin.properties.index')])
        ->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => config()->string('admin.credentials.password'),
        ])
        ->assertRedirect(route('admin.properties.index'));
});

it('answers an email nobody has with the same message as a wrong password', function (): void {
    from(route('admin.login.create'))
        ->post(route('admin.login.store'), [
            'email' => 'nobody@example.com',
            'password' => 'any-password',
        ])
        ->assertRedirect(route('admin.login.create'))
        ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);
});

it('refuses the sixth attempt of a minute for the same email and says how long to wait', function (): void {
    freezeTime();

    $attempt = fn () => from(route('admin.login.create'))->post(route('admin.login.store'), [
        'email' => 'admin@example.com',
        'password' => 'a-wrong-password',
    ]);

    collect(range(1, 5))
        ->each(function () use ($attempt): TestResponse {
            return $attempt()->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);
        });

    $attempt()
        ->assertRedirect(route('admin.login.create'))
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 60 seconds.']);
});

it('keeps the plain answer of the throttle for a page that is only read', function (): void {
    Route::middleware(['web', ThrottleRequests::with(maxAttempts: 1)])
        ->get('read-too-often', fn (): string => 'read');

    get('read-too-often')
        ->assertOk();

    get('read-too-often')
        ->assertTooManyRequests();
});

it('keeps counting the attempts of each email apart', function (): void {
    collect(range(1, 5))
        ->each(function (): TestResponse {
            return post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'a-wrong-password']);
        });

    post(route('admin.login.store'), ['email' => 'another@example.com', 'password' => 'a-wrong-password'])
        ->assertRedirect();
});

it('keeps refusing the attempts of an email after the administrator opens an unread message', function (): void {
    freezeTime();

    $administrator = User::factory()
        ->admin()
        ->create();

    $message = ContactMessage::factory()
        ->create(['read_at' => null]);

    collect(range(1, 5))
        ->each(function (): TestResponse {
            return post(route('admin.login.store'), ['email' => 'intruder@example.com', 'password' => 'a-wrong-password']);
        });

    actingAs($administrator)
        ->get(route('admin.contact-messages.show', $message->uuid))
        ->assertOk();

    auth()->logout();

    from(route('admin.login.create'))
        ->post(route('admin.login.store'), ['email' => 'intruder@example.com', 'password' => 'a-wrong-password'])
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 60 seconds.']);
});

it('refuses to sign in an account the guard finds with the right password but that is not a user of the panel', function (): void {
    // A provider of accounts that are not the users of the panel, which no configuration of the application uses.
    Auth::provider('accounts', function (): UserProvider {
        return new class implements UserProvider
        {
            public function retrieveById($identifier): ?Authenticatable
            {
                return null;
            }

            public function retrieveByToken($identifier, #[SensitiveParameter] $token): ?Authenticatable
            {
                return null;
            }

            public function updateRememberToken(Authenticatable $user, #[SensitiveParameter] $token): void {}

            /**
             * @param  array<mixed>  $credentials
             */
            public function retrieveByCredentials(#[SensitiveParameter] array $credentials): Authenticatable
            {
                return new GenericUser(['id' => 1, 'password' => 'hashed']);
            }

            /**
             * @param  array<mixed>  $credentials
             */
            public function validateCredentials(Authenticatable $user, #[SensitiveParameter] array $credentials): bool
            {
                return true;
            }

            /**
             * @param  array<mixed>  $credentials
             */
            public function rehashPasswordIfRequired(
                Authenticatable $user,
                #[SensitiveParameter] array $credentials,
                bool $force = false,
            ): void {}
        };
    });

    config()->set('auth.providers.users.driver', 'accounts');
    Auth::forgetGuards();

    withoutExceptionHandling()
        ->post(route('admin.login.store'), [
            'email' => 'ada@example.com',
            'password' => 'a-password',
        ]);
})->throws(UnexpectedAuthenticatableException::class);
