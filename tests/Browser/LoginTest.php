<?php

declare(strict_types=1);

use App\Models\User;

use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;

it('logs the administrator in through the login form and shows the dashboard', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['email' => 'admin@example.com']);

    visit(route('admin.login.create'))
        ->type('#email', 'admin@example.com')
        ->type('#password', config()->string('admin.credentials.password'))
        ->press('Sign in')
        ->assertPathIs('/admin/dashboard')
        ->assertNoJavaScriptErrors();

    assertAuthenticatedAs($administrator);
});

it('keeps a wrong password out and says why', function (): void {
    User::factory()
        ->admin()
        ->create(['email' => 'admin@example.com']);

    visit(route('admin.login.create'))
        ->type('#email', 'admin@example.com')
        ->type('#password', 'a-wrong-password')
        ->press('Sign in')
        ->assertSee('The provided credentials do not match our records.')
        ->assertPathIs('/admin/login')
        ->assertNoJavaScriptErrors();

    assertGuest();
});

it('signs the administrator out from the menu of the panel', function (): void {
    User::factory()
        ->admin()
        ->create(['email' => 'admin@example.com']);

    visit(route('admin.login.create'))
        ->type('#email', 'admin@example.com')
        ->type('#password', config()->string('admin.credentials.password'))
        ->press('Sign in')
        ->assertPathIs('/admin/dashboard')
        ->click('Open the user menu')
        ->click('Sign out')
        ->assertPathIs('/admin/login')
        ->assertNoJavaScriptErrors();

    assertGuest();
});
