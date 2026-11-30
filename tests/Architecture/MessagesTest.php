<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('leaves to the frontend every message the user reads after a request, so the backend never flashes one', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/routes"])
        ->name('*.php');

    $flashedMessage = '/\binertia\(\)\s*->\s*flash\(|\bInertia::flash\(|\bsession\(\)\s*->\s*flash\(|\bsession\(\s*[\'"]status[\'"]'
        .'|\b(?:back|redirect|to_route)\([^;]*?\)\s*->\s*with\(/';

    $violations = collect(iterator_to_array($files))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->isMatch($flashedMessage))
        ->map->getRelativePathname()
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
