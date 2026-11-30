<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('names each folder of an extension after the suffix its classes share', function (): void {
    $files = Finder::create()
        ->files()
        ->in(base_path('app/Extensions/*/*'))
        ->name('*.php');

    $violations = collect(iterator_to_array($files))
        ->reject(function (SplFileInfo $file): bool {
            $suffix = str($file->getPath())
                ->basename()
                ->singular()
                ->toString();

            return str($file->getBasename('.php'))->endsWith($suffix);
        })
        ->map(function (SplFileInfo $file): string {
            return str($file->getPathname())
                ->after(base_path().'/')
                ->toString();
        })
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
