<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

arch('every class in the middleware folder ends with Middleware')
    ->expect('App\Http\Middleware')
    ->toHaveSuffix('Middleware');

it('names every middleware of the application with the Middleware suffix, wherever it lives', function (): void {
    $files = Finder::create()
        ->files()
        ->in(base_path('app'))
        ->name('*.php');

    $violations = collect(iterator_to_array($files))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->contains('Closure $next'))
        ->map(function (SplFileInfo $file): string {
            return str($file->getRelativePathname())
                ->replace(['/', '.php'], ['\\', ''])
                ->prepend('App\\')
                ->toString();
        })
        ->filter(fn (string $class): bool => class_exists($class) && method_exists($class, 'handle'))
        ->reject(fn (string $class): bool => str($class)->endsWith('Middleware'))
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
