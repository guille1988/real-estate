<?php

declare(strict_types=1);

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('shares the global assets, the public key of the captcha and no user with the pages of a guest', function (): void {
    get(route('contact.index'))
        ->assertInertia(function (Assert $page): Assert {
            return $page
                ->has('globalAssets')
                ->where('captchaSiteKey', config()->string('services.turnstile.site_key'))
                ->where('auth.user', null);
        });
});

it('shares the authenticated user with the pages', function (): void {
    $user = User::factory()
        ->admin()
        ->create(['name' => 'Ada Lovelace']);

    actingAs($user)
        ->get(route('contact.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('auth.user.name', 'Ada Lovelace'));
});
