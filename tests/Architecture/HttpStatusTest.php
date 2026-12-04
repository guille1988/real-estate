<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('names every HTTP status with a constant of the Symfony response, never with a number', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/config", "$root/routes", "$root/tests"])
        ->name('*.php')
        ->notPath(['Fixtures', '#(^|/)cache/#', '#(^|/)ssr/#']);

    // A status given to a function that answers or asserts one, or compared with one.
    $numericStatus = '/\b(?:abort|abort_if|abort_unless|assertStatus|setStatusCode|status)\([^;]*?\b[1-5]\d{2}\b'
        .'|\b(?:response|redirect|redirectTo|json|noContent|view)\([^;]*,\s*[1-5]\d{2}\s*[,)]'
        .'|(?:status|statusCode|getStatusCode\(\)|status\(\))\s*[!=]==?\s*[1-5]\d{2}\b/i';

    $violations = collect(iterator_to_array($files))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->isMatch($numericStatus))
        ->map(function (SplFileInfo $file) use ($root): string {
            return str($file->getPathname())
                ->after("$root/")
                ->toString();
        })
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
