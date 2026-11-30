<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\Stringable;

function routesFile(): Stringable
{
    return str(File::get(base_path('routes/web.php')));
}

it('groups the routes by middleware outside and by controller inside, never by prefix or by name alone, and never points at a method with an array', function (): void {
    expect(routesFile()->matchAll('/^[ ]+Route::middleware\(/m')->all())->toBeEmpty()
        ->and(routesFile()->matchAll('/Route::(prefix|name|as)\(/')->all())->toBeEmpty()
        ->and(routesFile()->matchAll('/\[\w+::class, \'\w+\'\]/')->all())->toBeEmpty();
});

it('chains a controller group as controller, prefix, name and group', function (): void {
    $controllerGroups = routesFile()->matchAll('/Route::controller\([^;]*?->group\(/s');

    $misplacedCalls = $controllerGroups
        ->map(fn (string $group): string => str($group)->replaceMatches('/\s+/', '')->toString())
        ->reject(fn (string $group): bool => str($group)->test('/^Route::controller\(\w+::class\)(->prefix\(\'[^\']*\'\))?(->name\(\'[^\']*\'\))?->group\($/'));

    expect($controllerGroups->all())->not->toBeEmpty()
        ->and($misplacedCalls->all())->toBeEmpty();
});

it('names a group by its root, ending with the dot, and each route of a controller group without one', function (): void {
    $groupNames = routesFile()->matchAll('/->name\(\'([^\']*)\'\)\s*->group\(/');

    $controllerGroupBodies = routesFile()->matchAll('/Route::controller\(.*?->group\(function \(\): void \{(.*?)\n(?: {4}| {12})\}\);/s');

    $routeNamesWithADot = $controllerGroupBodies
        ->flatMap(fn (string $body): array => str($body)->matchAll('/->name\(\'([^\']*)\'\)/')->all())
        ->filter(fn (string $name): bool => str($name)->contains('.'));

    expect($groupNames->all())->not->toBeEmpty()
        ->and($groupNames->reject(fn (string $name): bool => str($name)->endsWith('.'))->all())->toBeEmpty()
        ->and($routeNamesWithADot->all())->toBeEmpty();
});

it('writes every middleware as its class, never as an alias', function (string $file, string $pattern): void {
    $middleware = str(File::get(base_path($file)))->matchAll($pattern);

    $aliases = $middleware
        ->map(fn (string $arguments): string => str($arguments)->replaceMatches('/::using\(\'[^\']*\'\)/', '')->toString())
        ->filter(fn (string $arguments): bool => str($arguments)->contains("'"));

    expect($middleware->all())->not->toBeEmpty()
        ->and($aliases->all())->toBeEmpty();
})->with([
    'in the routes' => ['routes/web.php', '/middleware\(((?:[^()]|\([^()]*\))*)\)/'],
    'in the web group' => ['bootstrap/app.php', '/web\(append: \[(.*?)\]\)/s'],
]);
