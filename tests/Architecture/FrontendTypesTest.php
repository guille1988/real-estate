<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('writes a union of strings only in its own file of types/app/types', function (): void {
    $files = Finder::create()
        ->files()
        ->in(resource_path('js'))
        ->name(['*.vue', '*.ts'])
        ->notPath(['actions', 'routes', 'wayfinder', 'types/app/types']);

    $stringUnion = "/('[^'\\n]*'\\s*\\|\\s*'[^'\\n]*')/";

    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($stringUnion): Collection {
        return str($file->getContents())
            ->matchAll($stringUnion)
            ->map(fn (string $union): string => $file->getRelativePathname().": $union");
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});
