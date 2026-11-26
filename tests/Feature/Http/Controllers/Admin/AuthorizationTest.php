<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;

/*
 * The login is for guests and the profile belongs to whoever is
 * signed in: neither asks for an administrator. Every other route
 * of the panel does, so a new one without #[Authorize] fails here.
 */
it('forbids every route of the panel, but the login and the profile, to a signed-in user who is not an administrator.', function (): void {
    $user = User::factory()
        ->create();

    $panelRoutes = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RoutingRoute $route): bool => str_starts_with($route->uri(), 'admin/'))
        ->reject(fn (RoutingRoute $route): bool => str_starts_with($route->uri(), 'admin/login'))
        ->reject(fn (RoutingRoute $route): bool => str_starts_with($route->uri(), 'admin/profile'));

    expect($panelRoutes)->not->toBeEmpty();

    // More routes are visited at once than the throttle of the application lets a browser visit.
    $this->withoutMiddleware(ThrottleRequests::class);

    $panelRoutes->each(function (RoutingRoute $route) use ($user): void {
        $records = collect($route->parameterNames())
            ->mapWithKeys(function (string $parameter): array {
                /** @var class-string<Model> $model */
                $model = str($parameter)
                    ->studly()
                    ->prepend('App\\Models\\')
                    ->toString();

                return [$parameter => $model::factory()->create()->getRouteKey()];
            });

        $response = $this->actingAs($user)
            ->call((string) data_get($route->methods(), 0), route((string) $route->getName(), $records->toArray()));

        expect($response->status())->toBe(403, "{$route->getName()} answered {$response->status()}");
    });
});
