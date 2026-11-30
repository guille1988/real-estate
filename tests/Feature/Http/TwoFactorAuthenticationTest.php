<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Models\User;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;
use PragmaRX\Google2FA\Google2FA;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\freezeTime;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\withSession;

it('sends an administrator with the second step on from the right password to the page of the code, still signed out', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create();

    post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => config()->string('admin.credentials.password'),
    ])
        ->assertRedirect(route('two-factor.login'))
        ->assertSessionHas('login.id', $user->id);

    assertGuest();
});

it('signs in with the password alone an administrator who began to turn the second step on but never confirmed it', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create(['two_factor_confirmed_at' => null]);

    post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => config()->string('admin.credentials.password'),
    ])->assertRedirect(route('admin.dashboard'));

    assertAuthenticatedAs($user);
});

it('sends to the login whoever reaches the page of the code without the right password first', function (): void {
    get(route('two-factor.login'))
        ->assertRedirect(route('admin.login.create'));
});

it('shows the page of the code once the password was right', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create();

    withSession(['login.id' => $user->id])
        ->get(route('two-factor.login'))
        ->assertInertia(fn (Assert $page): Assert => $page->component(PageEnum::AdminTwoFactorChallenge->value));
});

it('signs in with the code of the app and sends the administrator where they were going', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create();

    $secret = decrypt((string) $user->two_factor_secret);

    throw_unless(is_string($secret), 'The secret of the second step is text.');

    $code = app(Google2FA::class)->getCurrentOtp($secret);

    withSession(['login.id' => $user->id, 'url.intended' => route('admin.properties.index')])
        ->post(route('two-factor.login.store'), ['code' => $code])
        ->assertRedirect(route('admin.properties.index'));

    assertAuthenticatedAs($user);
});

it('refuses a wrong code of the app and keeps the administrator signed out', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create();

    withSession(['login.id' => $user->id])
        ->post(route('two-factor.login.store'), ['code' => '000000'])
        ->assertRedirect(route('two-factor.login'))
        ->assertSessionHasErrors('code');

    assertGuest();
});

it('signs in once with a recovery code, sent as the frontend writes it, and never again with the same one', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create();

    $recoveryCode = data_get($user->recoveryCodes(), 0);

    throw_unless(is_string($recoveryCode), 'A recovery code is text.');

    withSession(['login.id' => $user->id])
        ->post(route('two-factor.login.store'), ['recoveryCode' => $recoveryCode])
        ->assertRedirect(route('admin.dashboard'));

    assertAuthenticatedAs($user);

    expect($user->refresh()->recoveryCodes())->not->toContain($recoveryCode);
});

it('tells the browser to visit horizon as a whole page when that is where the administrator was going after the code', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create();

    $secret = decrypt((string) $user->two_factor_secret);

    throw_unless(is_string($secret), 'The secret of the second step is text.');

    $code = app(Google2FA::class)->getCurrentOtp($secret);

    withSession(['login.id' => $user->id, 'url.intended' => route('horizon.index')])
        ->withHeaders(['X-Inertia' => 'true'])
        ->post(route('two-factor.login.store'), ['code' => $code])
        ->assertConflict()
        ->assertHeader('X-Inertia-Location', route('horizon.index'));
});

it('lets five codes be tried a minute for one administrator, and asks to wait after that', function (): void {
    freezeTime();

    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create();

    Collection::times(5, function () use ($user): void {
        withSession(['login.id' => $user->id])
            ->post(route('two-factor.login.store'), ['code' => '000000'])
            ->assertRedirect(route('two-factor.login'));
    });

    withSession(['login.id' => $user->id])
        ->post(route('two-factor.login.store'), ['code' => '000000'])
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 60 seconds.']);
});

it('asks for the password again before the second step is turned on', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->post(route('admin.two-factor.authentication.store'))
        ->assertRedirect(route('admin.password-confirmation.show'));

    expect($user->refresh()->two_factor_secret)->toBeNull();
});

it('turns the second step on once the administrator confirms it with a code of the app', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->withSession(['auth.password_confirmed_at' => now()->unix()])
        ->post(route('admin.two-factor.authentication.store'))
        ->assertRedirect();

    $user->refresh();

    expect($user->hasEnabledTwoFactorAuthentication())->toBeFalse();

    $secret = decrypt((string) $user->two_factor_secret);

    throw_unless(is_string($secret), 'The secret of the second step is text.');

    $code = app(Google2FA::class)->getCurrentOtp($secret);

    actingAs($user)
        ->withSession(['auth.password_confirmed_at' => now()->unix()])
        ->post(route('admin.two-factor.confirmation.store'), ['code' => $code])
        ->assertRedirect();

    expect($user->refresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();
});

it('does not turn the second step on with a wrong code of the app', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create(['two_factor_confirmed_at' => null]);

    actingAs($user)
        ->withSession(['auth.password_confirmed_at' => now()->unix()])
        ->post(route('admin.two-factor.confirmation.store'), ['code' => '000000'])
        ->assertSessionHasErrorsIn('confirmTwoFactorAuthentication', 'code');

    expect($user->refresh()->hasEnabledTwoFactorAuthentication())->toBeFalse();
});

it('turns the second step off', function (): void {
    $user = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create();

    actingAs($user)
        ->withSession(['auth.password_confirmed_at' => now()->unix()])
        ->delete(route('admin.two-factor.authentication.destroy'))
        ->assertRedirect();

    expect($user->refresh()->two_factor_secret)->toBeNull()
        ->and($user->hasEnabledTwoFactorAuthentication())->toBeFalse();
});

it('tells the profile whether the second step is on', function (bool $isOn): void {
    $factory = User::factory()
        ->admin();

    $user = $isOn
        ? $factory->withTwoFactor()->create()
        : $factory->create();

    actingAs($user)
        ->get(route('admin.profile.edit'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('twoFactorEnabled', $isOn));
})->with([
    'on' => [true],
    'off' => [false],
]);
