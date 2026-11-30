<?php

declare(strict_types=1);

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

it('receives the form request first, then what the method works on, and the actions last', function (): void {
    $methods = collect(File::allFiles(app_path('Http/Controllers')))
        ->map(function (SplFileInfo $file): string {
            return str($file->getRelativePathname())
                ->replaceLast('.php', '')
                ->replace('/', '\\')
                ->prepend('App\\Http\\Controllers\\')
                ->toString();
        })
        ->flatMap(function (string $controller): array {
            throw_unless(class_exists($controller), "The class [$controller] does not exist.");

            return new ReflectionClass($controller)->getMethods(ReflectionMethod::IS_PUBLIC);
        })
        ->filter(fn (ReflectionMethod $method): bool => str($method->class)->startsWith('App\\'));

    $typeOf = function (ReflectionParameter $parameter): string {
        $type = $parameter->getType();

        return $type instanceof ReflectionNamedType ? $type->getName() : '';
    };

    $outOfOrder = $methods
        ->reject(function (ReflectionMethod $method) use ($typeOf): bool {
            $positions = collect($method->getParameters())
                ->map(fn (ReflectionParameter $parameter): int => match (true) {
                    is_subclass_of($typeOf($parameter), FormRequest::class) => 0,
                    str($typeOf($parameter))->startsWith('App\\Actions\\') => 2,
                    default => 1,
                });

            $sorted = $positions
                ->sort()
                ->values();

            return $positions->all() === $sorted->all();
        })
        ->map(fn (ReflectionMethod $method): string => "$method->class::{$method->getName()}()")
        ->values();

    expect($methods->all())->not->toBeEmpty()
        ->and($outOfOrder->all())->toBeEmpty();
});

it('names the action a controller method receives $action, or after its class when there are several', function (): void {
    $methods = collect(File::allFiles(app_path('Http/Controllers')))
        ->map(function (SplFileInfo $file): string {
            return str($file->getRelativePathname())
                ->replaceLast('.php', '')
                ->replace('/', '\\')
                ->prepend('App\\Http\\Controllers\\')
                ->toString();
        })
        ->flatMap(function (string $controller): array {
            throw_unless(class_exists($controller), "The class [$controller] does not exist.");

            return new ReflectionClass($controller)->getMethods(ReflectionMethod::IS_PUBLIC);
        })
        ->filter(fn (ReflectionMethod $method): bool => str($method->class)->startsWith('App\\'));

    $typeOf = function (ReflectionParameter $parameter): string {
        $type = $parameter->getType();

        return $type instanceof ReflectionNamedType ? $type->getName() : '';
    };

    $misnamed = $methods
        ->flatMap(function (ReflectionMethod $method) use ($typeOf): Collection {
            $actions = collect($method->getParameters())
                ->filter(function (ReflectionParameter $parameter) use ($typeOf): bool {
                    return str($typeOf($parameter))->startsWith('App\\Actions\\');
                });

            return $actions
                ->reject(function (ReflectionParameter $parameter) use ($actions, $typeOf): bool {
                    $expectedName = $actions->count() === 1
                        ? 'action'
                        : str(class_basename($typeOf($parameter)))->lcfirst()->toString();

                    return $parameter->getName() === $expectedName;
                })
                ->map(function (ReflectionParameter $parameter) use ($method): string {
                    return "$method->class::{$method->getName()}(\$$parameter->name)";
                });
        })
        ->values();

    expect($misnamed->all())->toBeEmpty();
});

it('gives a controller only the methods of a resource, or a single __invoke', function (): void {
    $methods = collect(File::allFiles(app_path('Http/Controllers')))
        ->map(function (SplFileInfo $file): string {
            return str($file->getRelativePathname())
                ->replaceLast('.php', '')
                ->replace('/', '\\')
                ->prepend('App\\Http\\Controllers\\')
                ->toString();
        })
        ->flatMap(function (string $controller): array {
            throw_unless(class_exists($controller), "The class [$controller] does not exist.");

            return new ReflectionClass($controller)->getMethods(ReflectionMethod::IS_PUBLIC);
        })
        ->filter(fn (ReflectionMethod $method): bool => str($method->class)->startsWith('App\\'));

    $resourceMethods = ['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'];

    $beyondAResource = $methods
        ->groupBy->class
        ->map(fn (Collection $methods): array => $methods->map->getName()->all())
        ->reject(function (array $methods) use ($resourceMethods): bool {
            $others = collect($methods)->diff($resourceMethods);

            return $methods === ['__invoke'] || $others->isEmpty();
        })
        ->keys();

    expect($beyondAResource->all())->toBeEmpty();
});
