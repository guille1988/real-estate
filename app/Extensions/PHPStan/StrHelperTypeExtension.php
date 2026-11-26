<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Support\Str;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Type\ExpressionTypeResolverExtension;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;

/*
 * Larastan types `str()` without arguments as `mixed`, which makes
 * `str()->random()` fail at the maximum level. At runtime that call returns
 * an object that forwards every method to `Illuminate\Support\Str`, so this
 * extension tells PHPStan exactly that.
 */
final class StrHelperTypeExtension implements ExpressionTypeResolverExtension
{
    public function getType(Expr $expression, Scope $scope): ?Type
    {
        $isStrWithoutArguments = $expression instanceof FuncCall
            && $expression->name instanceof Name
            && $expression->name->toLowerString() === 'str'
            && $expression->getArgs() === [];

        return $isStrWithoutArguments
            ? new ObjectType(Str::class)
            : null;
    }
}
