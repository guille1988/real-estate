<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('makes every public method of a collection class return a collection', function (): void {
    $violations = collect(File::files(base_path('app/Collections')))->flatMap(function (SplFileInfo $file): Collection {
        $class = str($file->getFilenameWithoutExtension())
            ->prepend('App\\Collections\\')
            ->toString();

        throw_unless(class_exists($class), "The class [$class] does not exist.");

        return collect(new ReflectionClass($class)->getMethods(ReflectionMethod::IS_PUBLIC))
            ->filter(fn (ReflectionMethod $method): bool => $method->getDeclaringClass()->getName() === $class)
            ->reject(function (ReflectionMethod $method): bool {
                $returnType = $method->getReturnType();

                return $returnType instanceof ReflectionNamedType
                    && ($returnType->getName() === 'self' || is_a($returnType->getName(), Collection::class, true));
            })
            ->map(fn (ReflectionMethod $method): string => "$class::{$method->getName()}");
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('reads a property or calls a method on every item through the higher order proxy, not through a closure', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/config", "$root/database", "$root/routes", "$root/tests"])
        ->name('*.php')
        ->notPath(['Fixtures', '#(^|/)cache/#', '#(^|/)ssr/#']);

    $methods = 'map|filter|reject|each|every|some|sum|avg|average|contains|sortBy|sortByDesc|unique|groupBy|keyBy|partition|first|flatMap|max|min|skipUntil|skipWhile|takeUntil|takeWhile';
    $closureThatOnlyReadsItsItem = '/->(?:'.$methods.')\(\s*fn \((?:[\w\\\\|?]+ )?\$(\w+)\)(?:: [\w\\\\|?]+)? => \$\1->\w+(?:\(\))?\s*\)/';

    $violations = collect(iterator_to_array($files))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->isMatch($closureThatOnlyReadsItsItem))
        ->map(function (SplFileInfo $file) use ($root): string {
            return str($file->getPathname())
                ->after("$root/")
                ->toString();
        })
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
