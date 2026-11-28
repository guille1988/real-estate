<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('writes one line comments with //, longer ones as a block and docblocks only for types', function (): void {
    $root = dirname(__DIR__, 2);

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/database", "$root/routes", "$root/tests", "$root/resources/js"])
        ->name(['*.php', '*.ts', '*.vue'])
        ->notPath(['Fixtures', 'Routes/', 'cache']);

    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file): Collection {
        $code = $file->getContents();
        $name = $file->getRelativePathname();

        $consecutiveLineComments = str($code)->matchAll('/^[ \t]*\/\/[^\n]*\n[ \t]*\/\//m');
        $docblocks = str($code)->matchAll('/^[ \t]*(\/\*\*.*?\*\/)/ms');
        $singleLineBlocks = str($code)->matchAll('/^[ \t]*\/\*(?!\*)[^\n]*\*\/[ \t]*$/m');

        return collect([
            "$name uses // for a comment of several lines" => $consecutiveLineComments->isNotEmpty(),
            "$name uses /** for a comment without type information" => $docblocks->contains(
                fn (string $docblock): bool => ! str_contains($docblock, '@'),
            ),
            "$name uses /* */ for a comment of one line" => $singleLineBlocks->isNotEmpty(),
        ])
            ->filter()
            ->keys();
    });

    expect($violations)->toBeEmpty();
});
