<?php

declare(strict_types=1);

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('sends a guest who opens the panel to the login', function (): void {
    get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login.create'));
});

it('sends an administrator who opens the panel to the dashboard', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin'))
        ->assertRedirect(route('admin.dashboard'));
});
