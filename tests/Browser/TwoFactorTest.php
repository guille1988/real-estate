<?php

declare(strict_types=1);

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticatedAs;

it('asks the administrator with the second step on for the code of the app after the password, and lets them in with it', function (): void {
    $administrator = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create(['email' => 'admin@example.com']);

    $page = visit(route('admin.login.create'))
        ->type('#email', 'admin@example.com')
        ->type('#password', config()->string('admin.credentials.password'))
        ->press(__('admin.auth.sign_in'))
        ->assertPathIs('/admin/two-factor-challenge')
        ->assertSee(__('admin.two_factor_challenge.code_description'));

    $secret = decrypt((string) $administrator->two_factor_secret);

    throw_unless(is_string($secret), 'The secret of the second step is text.');

    $code = app(Google2FA::class)->getCurrentOtp($secret);

    $page->type('#code', $code)
        ->press(__('admin.two_factor_challenge.verify'))
        ->assertPathIs('/admin/dashboard')
        ->assertNoJavaScriptErrors();

    assertAuthenticatedAs($administrator);
});

it('lets the administrator in with a recovery code instead of the code of the app', function (): void {
    $administrator = User::factory()
        ->admin()
        ->withTwoFactor()
        ->create(['email' => 'admin@example.com']);

    $recoveryCode = data_get($administrator->recoveryCodes(), 0);

    throw_unless(is_string($recoveryCode), 'A recovery code is text.');

    visit(route('admin.login.create'))
        ->type('#email', 'admin@example.com')
        ->type('#password', config()->string('admin.credentials.password'))
        ->press(__('admin.auth.sign_in'))
        ->click(__('admin.two_factor_challenge.use_recovery_code'))
        ->type('#recoveryCode', $recoveryCode)
        ->press(__('admin.two_factor_challenge.verify'))
        ->assertPathIs('/admin/dashboard')
        ->assertNoJavaScriptErrors();

    assertAuthenticatedAs($administrator);
});

it('turns the second step on from the profile: the password first, then the code of the app, then the recovery codes', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator);

    $page = visit(route('admin.profile.edit'))
        ->click('@two-factor-switch')
        ->type('#confirmPassword', config()->string('admin.credentials.password'))
        ->press(__('admin.auth.confirm'))
        ->assertVisible('[data-test="two-factor-qr-code"] svg');

    $secret = decrypt((string) $administrator->refresh()->two_factor_secret);

    throw_unless(is_string($secret), 'The secret of the second step is text.');

    $page->assertSee($secret)
        ->type('#twoFactorCode', app(Google2FA::class)->getCurrentOtp($secret))
        ->press('@two-factor-confirm')
        ->assertSee(__('admin.two_factor.recovery_codes'));

    $recoveryCode = data_get($administrator->refresh()->recoveryCodes(), 0);

    throw_unless(is_string($recoveryCode), 'A recovery code is text.');

    $page->assertSee($recoveryCode)
        ->assertNoJavaScriptErrors();

    expect($administrator->hasEnabledTwoFactorAuthentication())->toBeTrue();
});
