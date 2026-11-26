<?php

declare(strict_types=1);

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shares the global assets and no user with the pages of a guest.', function (): void {
    $this->get(route('contact.index'))
        ->assertInertia(function (Assert $page): Assert {
            return $page
                ->has('globalAssets')
                ->where('auth.user', null);
        });
});

it('shares the authenticated user with the pages.', function (): void {
    $user = User::factory()
        ->admin()
        ->create(['name' => 'Ada Lovelace']);

    $this->actingAs($user)
        ->get(route('contact.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('auth.user.name', 'Ada Lovelace'));
});
