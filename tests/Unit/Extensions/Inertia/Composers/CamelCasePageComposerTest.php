<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\from;
use function Pest\Laravel\get;

it('paints the first visit from a page whose props are in camelCase', function (): void {
    get(route('contact.index'))
        ->assertOk()
        ->assertSee('officeLocations', false)
        ->assertDontSee('office_locations', false);
});

it('gives the frontend the validation errors under camelCase names', function (): void {
    from(route('contact.index'))
        ->post(route('contact.store'), ['firstName' => '']);

    get(route('contact.index'))
        ->assertInertia(function (Assert $page): Assert {
            return $page
                ->has('errors.firstName')
                ->missing('errors.first_name');
        });
});
