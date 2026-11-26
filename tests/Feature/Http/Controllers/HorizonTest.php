<?php

declare(strict_types=1);

use App\Models\User;

it('sends a guest to the login of the application instead of the horizon dashboard.', function (): void {
    $this->get(route('horizon.index'))
        ->assertRedirect(route('admin.login.create'));
});

it('forbids the horizon dashboard to a user who is not an administrator.', function (): void {
    $user = User::factory()
        ->create();

    $this->actingAs($user)
        ->get(route('horizon.index'))
        ->assertForbidden();
});

it('opens the horizon dashboard to an administrator who is signed in.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('horizon.index'))
        ->assertOk();
});
