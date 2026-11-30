<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('redirects to login if there is no session', function (): void {
    get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login.create'));
});

it('shows the dashboard with the messages of the last twelve months and seven days and the stats', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminDashboard->value)
                ->has('lastTwelveMonthsMessages.labels', 12)
                ->has('lastTwelveMonthsMessages.counts', 12)
                ->has('lastSevenDaysMessages.labels', 7)
                ->has('lastSevenDaysMessages.counts', 7)
                ->has('stats', 3);
        });
});
