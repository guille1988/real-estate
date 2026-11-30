<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\withoutMiddleware;

/*
 * The login is for guests and the profile belongs to whoever is signed in: neither asks for
 * an administrator. Every other route of the panel does, so a new one without #[Authorize]
 * fails here.
 */
it('forbids every route of the panel, but the login and the profile, to a signed-in user who is not an administrator', function (): void {
    $user = User::factory()
        ->create();

    $panelRoutes = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RoutingRoute $route): bool => str($route->uri())->startsWith('admin/'))
        ->reject(fn (RoutingRoute $route): bool => str($route->uri())->startsWith('admin/login'))
        ->reject(fn (RoutingRoute $route): bool => str($route->uri())->startsWith('admin/profile'));

    expect($panelRoutes)->not->toBeEmpty();

    // More routes are visited at once than the throttle of the application lets a browser visit.
    withoutMiddleware(ThrottleRequests::class);

    $panelRoutes->each(function (RoutingRoute $route) use ($user): void {
        $records = str($route->uri())
            ->matchAll('/\{(\w+)\}/')
            ->mapWithKeys(function (string $parameter): array {
                $model = str($parameter)
                    ->studly()
                    ->prepend('App\\Models\\')
                    ->toString();

                throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

                $routeKey = Factory::factoryForModel($model)
                    ->createOne()
                    ->getRouteKey();

                return [$parameter => $routeKey];
            });

        $method = data_get($route->methods(), 0);

        throw_unless(is_string($method), "{$route->getName()} answers no method.");

        $response = actingAs($user)
            ->call($method, route((string) $route->getName(), $records->all()));

        expect($response->status())->toBe(Response::HTTP_FORBIDDEN, "{$route->getName()} answered {$response->status()}");
    });
});
