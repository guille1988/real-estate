<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('shares no function between tests beyond the helpers a whole family of them uses', function (): void {
    $files = Finder::create()
        ->files()
        ->in(base_path('tests'))
        ->name('*.php')
        ->notPath(['Fixtures', '#^Support/#']);

    // Every test that reads the part of the cache the panel empties asks for it the same way.
    $allowedHelpers = ['propertiesCache'];

    $sharedFunctions = collect(iterator_to_array($files))
        ->flatMap(fn (SplFileInfo $file): array => str($file->getContents())->matchAll('/^function (\w+)\(/m')->all())
        ->reject(fn (string $function): bool => in_array($function, $allowedHelpers, true))
        ->values();

    expect($sharedFunctions->all())->toBeEmpty($sharedFunctions->toJson());
});

it('lets each test build its own world, keeping beforeEach and afterEach to where nothing else works', function (): void {
    $files = Finder::create()
        ->files()
        ->in(base_path('tests'))
        ->name('*.php')
        ->notPath(['Fixtures', '#^Support/#']);

    // tests/Pest.php keeps every test off the outside world and on the build.
    $justified = ['Pest.php'];

    $hooked = collect(iterator_to_array($files))
        ->reject(fn (SplFileInfo $file): bool => in_array($file->getRelativePathname(), $justified, true))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->isMatch('/\b(?:beforeEach|afterEach)\(/'))
        ->map->getRelativePathname()
        ->values();

    expect($hooked->all())->toBeEmpty($hooked->toJson());
});

it('builds every Data object of a test with from(), never with new', function (): void {
    $files = Finder::create()
        ->files()
        ->in(base_path('tests'))
        ->name('*.php')
        ->notPath(['Fixtures', '#^Support/#']);

    $builtWithNew = collect(iterator_to_array($files))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->isMatch('/\bnew \w+Data\(/'))
        ->map->getRelativePathname()
        ->values();

    expect($builtWithNew->all())->toBeEmpty($builtWithNew->toJson());
});
