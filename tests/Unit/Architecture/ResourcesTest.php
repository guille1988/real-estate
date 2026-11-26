<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('names every key of a resource in snake_case, as the page is converted to camelCase on its way out.', function (): void {
    $files = Finder::create()
        ->files()
        ->in(dirname(__DIR__, 3).'/app/Http/Resources')
        ->name('*.php');

    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file): Collection {
        return str($file->getContents())
            ->matchAll("/^\s+'([a-z]+[A-Z]\w*)' =>/m")
            ->map(fn (string $key): string => $file->getRelativePathname().": $key");
    });

    expect($violations->toArray())->toBeEmpty();
});
