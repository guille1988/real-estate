<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('asks whether a value is null with isset() and is_null(), never by comparing with null', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/config", "$root/database", "$root/routes", "$root/tests"])
        ->name('*.php')
        ->notPath(['Fixtures', '#(^|/)cache/#', '#(^|/)ssr/#']);

    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($root): Collection {
        // Only PHP code counts: the tokens leave out what sits inside a string, such as a script sent to the browser.
        $code = collect(PhpToken::tokenize($file->getContents()))
            ->reject->isIgnorable()
            ->values();

        return $code
            ->filter(function (PhpToken $token, int $position) use ($code): bool {
                $isNull = function (?PhpToken $neighbour): bool {
                    return str($neighbour->text ?? '')
                        ->lower()
                        ->is('null');
                };

                return $token->is([T_IS_IDENTICAL, T_IS_NOT_IDENTICAL])
                    && ($isNull($code->get($position - 1)) || $isNull($code->get($position + 1)));
            })
            ->map(function (PhpToken $token) use ($file, $root): string {
                return str($file->getPathname())
                    ->after("$root/")
                    ->append(":$token->line")
                    ->toString();
            });
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});
