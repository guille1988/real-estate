<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

/*
 * A set of values two places share is an enum, a value only its class reads is a private property, what
 * a model knows how to work out is a method of it, and a value of a test is a variable of that test. Only
 * Laravel's own public/index.php defines one, which is not the application's.
 */
it('declares no constant anywhere in the application or its tests', function (): void {
    $root = base_path();

    $files = Finder::create()
        ->files()
        ->in(["$root/app", "$root/bootstrap", "$root/config", "$root/database", "$root/lang", "$root/routes", "$root/tests"])
        ->name('*.php')
        ->notPath(['#(^|/)cache/#', '#(^|/)ssr/#']);

    $constants = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($root): Collection {
        // Only PHP code counts: the tokens leave out a `const` of JavaScript written inside a string.
        $code = collect(PhpToken::tokenize($file->getContents()))
            ->reject->isIgnorable()
            ->values();

        return $code
            ->filter(function (PhpToken $token, int $position) use ($code): bool {
                $previous = $code->get($position - 1);
                $next = $code->get($position + 1);

                $callsDefine = $token->is(T_STRING)
                    && $token->text === 'define'
                    && $previous?->is([T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON]) !== true
                    && $next?->text === '(';

                return $token->is(T_CONST) || $callsDefine;
            })
            ->map(function (PhpToken $token) use ($file, $root): string {
                return str($file->getPathname())
                    ->after("$root/")
                    ->append(":$token->line")
                    ->toString();
            });
    });

    expect($constants->all())->toBeEmpty($constants->toJson());
});
