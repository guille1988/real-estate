<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Support\Collection;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\ArrayType;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\ErrorType;
use PHPStan\Type\Type;

/*
 * Laravel types Collection::toArray() as array<TKey, mixed>, because an item that is
 * Arrayable is turned into an array on the way. A collection whose items can never be
 * objects (strings, numbers) keeps them as they are, so this extension tells PHPStan the
 * exact type for those.
 */
final class CollectionToArrayTypeExtension implements DynamicMethodReturnTypeExtension
{
    public function getClass(): string
    {
        return Collection::class;
    }

    public function isMethodSupported(MethodReflection $methodReflection): bool
    {
        return $methodReflection->getName() === 'toArray';
    }

    public function getTypeFromMethodCall(
        MethodReflection $methodReflection,
        MethodCall $methodCall,
        Scope $scope
    ): ?Type {
        $collectionType = $scope->getType($methodCall->var);
        $keyType = $collectionType->getTemplateType(Collection::class, 'TKey');
        $valueType = $collectionType->getTemplateType(Collection::class, 'TValue');

        $isKnown = ! $keyType instanceof ErrorType && ! $valueType instanceof ErrorType;

        return $isKnown && $valueType->isObject()->no()
            ? new ArrayType($keyType, $valueType)
            : null;
    }
}
