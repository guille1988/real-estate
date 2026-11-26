<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia as Assert;

it('paints the first visit from a page whose props are in camelCase.', function (): void {
    $this->get(route('contact.index'))
        ->assertOk()
        ->assertSee('officeLocations', false)
        ->assertDontSee('office_locations', false);
});

it('gives the frontend the validation errors under camelCase names.', function (): void {
    $this->from(route('contact.index'))
        ->post(route('contact.store'), ['firstName' => '']);

    $this->get(route('contact.index'))
        ->assertInertia(function (Assert $page): Assert {
            return $page
                ->has('errors.firstName')
                ->missing('errors.first_name');
        });
});
