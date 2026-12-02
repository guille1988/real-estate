<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

/*
 * The grays of the frontend follow the appearance: a component paints with the shades of
 * app.css (`bg-shade-900`, `text-ink`, `bg-canvas`), which turn around in the light one.
 * A fixed gray is written only for the dark appearance (`dark:bg-[#111]`) or for what is
 * dark in both, like the backdrop behind the menu of the panel on a phone.
 */
it('paints the frontend with the colors of the appearance, never with a fixed gray', function (): void {
    $files = Finder::create()
        ->files()
        ->in(resource_path('js'))
        ->name(['*.vue', '*.ts'])
        ->notPath(['actions', 'routes/', 'wayfinder', 'lang/']);

    $darkInBoth = ['bg-gray-900/80'];

    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($darkInBoth): Collection {
        return str($file->getContents())
            ->matchAll('/(?<![\w:\/-])((?:[a-z-]+:)*(?:bg|text|border|divide|ring|outline|placeholder|from|to|via|fill|stroke)-(?:gray|neutral|zinc|slate|stone)-\d+(?:\/\d+)?)(?![\w-])/')
            ->reject(function (string $class) use ($darkInBoth): bool {
                return str($class)->startsWith('dark:') || in_array($class, $darkInBoth, true);
            })
            ->unique()
            ->map(fn (string $class): string => $file->getRelativePathname().": $class");
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});

// A badge names its color by a word (`'indigo'`) so each type looks different; a class is never indigo.
it('paints the accents of the frontend in the purple of the brand, never in indigo', function (): void {
    $files = Finder::create()
        ->files()
        ->in(resource_path('js'))
        ->name(['*.vue', '*.ts'])
        ->notPath(['actions', 'routes/', 'wayfinder', 'lang/']);

    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file): Collection {
        return str($file->getContents())
            ->matchAll('/[\w:-]*indigo-\d+(?:\/\d+)?/')
            ->unique()
            ->map(fn (string $class): string => $file->getRelativePathname().": $class");
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});
