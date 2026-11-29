<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('opens every component with its script, before its template, and leaves its style for the end.', function (): void {
    $files = Finder::create()
        ->files()
        ->in(base_path('resources/js'))
        ->name('*.vue');

    $outOfOrder = collect(iterator_to_array($files))
        ->reject(function (SplFileInfo $file): bool {
            $blocks = str($file->getContents())
                ->matchAll('/^<(script|template|style)\b/m')
                ->all();

            $expected = collect($blocks)
                ->sortBy(fn (string $block): int => match ($block) {
                    'script' => 0,
                    'template' => 1,
                    default => 2,
                })
                ->values()
                ->all();

            return $blocks === $expected;
        })
        ->map->getRelativePathname()
        ->values();

    expect($outOfOrder->all())->toBeEmpty();
});
