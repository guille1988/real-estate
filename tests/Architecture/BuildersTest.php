<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

it('makes every public method of a builder return the builder itself', function (): void {
    $violations = collect(File::files(base_path('app/Builders')))->flatMap(function (SplFileInfo $file): Collection {
        $class = str($file->getFilenameWithoutExtension())
            ->prepend('App\\Builders\\')
            ->toString();

        throw_unless(class_exists($class), "The class [$class] does not exist.");

        return collect(new ReflectionClass($class)->getMethods(ReflectionMethod::IS_PUBLIC))
            ->filter(fn (ReflectionMethod $method): bool => $method->getDeclaringClass()->getName() === $class)
            ->reject(function (ReflectionMethod $method): bool {
                $returnType = $method->getReturnType();

                return $returnType instanceof ReflectionNamedType
                    && ($returnType->getName() === 'self' || is_a($returnType->getName(), Builder::class, true));
            })
            ->map(fn (ReflectionMethod $method): string => "$class::{$method->getName()}");
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});
