<?php

declare(strict_types=1);

use App\Http\Middleware\EnsureUserIsAdminMiddleware;
use App\Models\User;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;

it('forbids the routes of the panel to a signed-in user who is not an administrator.', function (): void {
    $user = User::factory()
        ->create();

    // A route with a parameter looks its record up first, so the ones without are the ones visited.
    $panelRoutes = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RoutingRoute $route): bool => in_array(EnsureUserIsAdminMiddleware::class, $route->gatherMiddleware(), true))
        ->filter(fn (RoutingRoute $route): bool => $route->parameterNames() === []);

    expect($panelRoutes)->not->toBeEmpty();

    // More routes are visited at once than the throttle of the application lets a browser visit.
    $this->withoutMiddleware(ThrottleRequests::class);

    $panelRoutes->each(function (RoutingRoute $route) use ($user): void {
        $this->actingAs($user)
            ->call((string) data_get($route->methods(), 0), route((string) $route->getName()))
            ->assertForbidden();
    });
});

it('puts every route of the panel behind the administrator check, but the login.', function (): void {
    $unprotected = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RoutingRoute $route): bool => str_starts_with($route->uri(), 'admin/') && ! str_starts_with($route->uri(), 'admin/login'))
        ->reject(fn (RoutingRoute $route): bool => in_array(EnsureUserIsAdminMiddleware::class, $route->gatherMiddleware(), true))
        ->map->uri()
        ->values();

    expect($unprotected->toArray())->toBeEmpty();
});
