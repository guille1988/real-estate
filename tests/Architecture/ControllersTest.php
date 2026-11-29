<?php

declare(strict_types=1);

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Every public method of the controllers of the application.
 *
 * @return Collection<int, ReflectionMethod>
 */
function everyControllerMethod(): Collection
{
    $methods = collect(File::allFiles(app_path('Http/Controllers')))
        ->map(fn (SplFileInfo $file): string => str($file->getRelativePathname())->replaceLast('.php', '')->replace('/', '\\')->prepend('App\\Http\\Controllers\\')->toString())
        ->flatMap(function (string $controller): array {
            throw_unless(class_exists($controller), "The class [$controller] does not exist.");

            return new ReflectionClass($controller)->getMethods(ReflectionMethod::IS_PUBLIC);
        })
        ->filter(fn (ReflectionMethod $method): bool => str($method->class)->startsWith('App\\'));

    throw_if($methods->isEmpty(), 'No controller method was found.');

    return $methods;
}

function typeOf(ReflectionParameter $parameter): string
{
    $type = $parameter->getType();

    return $type instanceof ReflectionNamedType ? $type->getName() : '';
}

it('receives the form request first, then what the method works on, and the actions last', function (): void {
    $outOfOrder = everyControllerMethod()
        ->reject(function (ReflectionMethod $method): bool {
            $positions = collect($method->getParameters())
                ->map(fn (ReflectionParameter $parameter): int => match (true) {
                    is_subclass_of(typeOf($parameter), FormRequest::class) => 0,
                    str(typeOf($parameter))->startsWith('App\\Actions\\') => 2,
                    default => 1,
                });

            return $positions->all() === $positions->sort()->values()->all();
        })
        ->map(fn (ReflectionMethod $method): string => "$method->class::{$method->getName()}()")
        ->values();

    expect($outOfOrder->all())->toBeEmpty();
});

it('names the action a controller method receives $action, or after its class when there are several', function (): void {
    $misnamed = everyControllerMethod()
        ->flatMap(function (ReflectionMethod $method): Collection {
            $actions = collect($method->getParameters())
                ->filter(fn (ReflectionParameter $parameter): bool => str(typeOf($parameter))->startsWith('App\\Actions\\'));

            return $actions
                ->reject(fn (ReflectionParameter $parameter): bool => $parameter->getName() === ($actions->count() === 1
                    ? 'action'
                    : str(class_basename(typeOf($parameter)))->lcfirst()->toString()))
                ->map(fn (ReflectionParameter $parameter): string => "$method->class::{$method->getName()}(\$$parameter->name)");
        })
        ->values();

    expect($misnamed->all())->toBeEmpty();
});

it('gives a controller only the methods of a resource, or a single __invoke', function (): void {
    $resourceMethods = ['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'];

    $beyondAResource = everyControllerMethod()
        ->groupBy(fn (ReflectionMethod $method): string => $method->class)
        ->map(fn (Collection $methods): array => $methods->map(fn (ReflectionMethod $method): string => $method->getName())->all())
        ->reject(fn (array $methods): bool => $methods === ['__invoke'] || collect($methods)->diff($resourceMethods)->isEmpty())
        ->keys();

    expect($beyondAResource->all())->toBeEmpty();
});
