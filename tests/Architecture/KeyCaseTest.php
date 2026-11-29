<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('converts between camelCase and snake_case only through KeyCaseSupport, the one level of a Data object, or the values of an enum.', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/database", "$root/routes"])
        ->name('*.php')
        ->notPath(['Extensions/Inertia/Converters/Support/KeyCaseSupport.php', 'Enums/Traits/TravelsToFrontend.php', 'Data/AbstractData.php']);

    $caseConversion = '/->(camel|snake)\(|Str::(camel|snake)\(|\b(camel_case|snake_case)\(/';

    $violations = collect(iterator_to_array($files))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->test($caseConversion))
        ->map->getRelativePathname()
        ->values();

    expect($violations->all())->toBeEmpty();
});
