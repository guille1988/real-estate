<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('names every prop, field, type key and enum value of the frontend in camelCase.', function (): void {
    $files = Finder::create()
        ->files()
        ->in(dirname(__DIR__, 2).'/resources/js')
        ->name(['*.vue', '*.ts'])
        ->notPath(['actions', 'routes/', 'wayfinder']);

    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file): Collection {
        return str($file->getContents())
            ->matchAll('/(?<![\w.-])([a-z]+(?:_[a-z0-9]+)+)(?![\w-])/')
            ->unique()
            ->map(fn (string $name): string => $file->getRelativePathname().": $name");
    });

    expect($violations->toArray())->toBeEmpty();
});
