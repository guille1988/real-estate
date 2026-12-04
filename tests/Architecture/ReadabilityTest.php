<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('writes a chain of three or more calls with one call per line', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/config", "$root/database", "$root/routes", "$root/tests"])
        ->name('*.php')
        ->notPath(['Fixtures', '#(^|/)cache/#', '#(^|/)ssr/#']);

    // Every line of the project's PHP, keyed by its file and line number.
    $lines = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($root): Collection {
        $path = str($file->getPathname())
            ->after("$root/")
            ->toString();

        return str($file->getContents())
            ->explode("\n")
            ->mapWithKeys(fn (string $line, int $number): array => ["$path:".($number + 1) => $line]);
    });

    $call = '[A-Za-z_]+\([^()]*(?:\([^()]*\))?[^()]*\)';

    // The first call is a method (->, ::) or a function (now(), str(), actingAs()) that starts the chain.
    $chain = "/(?:->|::|(?<![\\w>:$\\\\]))$call(?:\??->$call){2,}/";

    $violations = $lines
        // A column definition in a migration stays on one line; the rules allow it.
        ->reject(fn (string $line, string $location): bool => str($location)->startsWith('database/migrations/'))
        ->filter(fn (string $line): bool => str($line)->isMatch($chain))
        ->keys();

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('never builds a chain inside the header of a loop or a condition', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/config", "$root/database", "$root/routes", "$root/tests"])
        ->name('*.php')
        ->notPath(['Fixtures', '#(^|/)cache/#', '#(^|/)ssr/#']);

    // Every line of the project's PHP, keyed by its file and line number.
    $lines = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($root): Collection {
        $path = str($file->getPathname())
            ->after("$root/")
            ->toString();

        return str($file->getContents())
            ->explode("\n")
            ->mapWithKeys(fn (string $line, int $number): array => ["$path:".($number + 1) => $line]);
    });

    $call = '[A-Za-z_]+\([^()]*(?:\([^()]*\))?[^()]*\)';
    $chainInHeader = "/^\s*(?:foreach|if|while|for) \(.*(?:->|::)$call\??->$call/";

    $violations = $lines
        ->filter(fn (string $line): bool => str($line)->isMatch($chainInHeader))
        ->keys();

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('never lets an arrow function push its line past 120 characters', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/config", "$root/database", "$root/routes", "$root/tests"])
        ->name('*.php')
        ->notPath(['Fixtures', '#(^|/)cache/#', '#(^|/)ssr/#']);

    // Every line of the project's PHP, keyed by its file and line number.
    $lines = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($root): Collection {
        $path = str($file->getPathname())
            ->after("$root/")
            ->toString();

        return str($file->getContents())
            ->explode("\n")
            ->mapWithKeys(fn (string $line, int $number): array => ["$path:".($number + 1) => $line]);
    });

    $violations = $lines
        ->filter(fn (string $line): bool => str($line)->isMatch('/\bfn \(/') && str($line)->length() > 120)
        ->keys();

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('puts each parameter of a signature on its own line when the signature passes 120 characters', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/config", "$root/database", "$root/routes", "$root/tests"])
        ->name('*.php')
        ->notPath(['Fixtures', '#(^|/)cache/#', '#(^|/)ssr/#']);

    // Every line of the project's PHP, keyed by its file and line number.
    $lines = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($root): Collection {
        $path = str($file->getPathname())
            ->after("$root/")
            ->toString();

        return str($file->getContents())
            ->explode("\n")
            ->mapWithKeys(fn (string $line, int $number): array => ["$path:".($number + 1) => $line]);
    });

    $violations = $lines
        ->filter(fn (string $line): bool => str($line)->isMatch('/\bfunction \w+\(/') && str($line)->length() > 120)
        ->keys();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
