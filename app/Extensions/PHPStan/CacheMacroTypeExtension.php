<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Http\Resources\Json\JsonResource;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\ArrayType;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\MixedType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;

/*
 * AppServiceProvider adds `rememberWithTtl()` and `rememberUnlessEmpty()` to the cache as
 * macros, and PHPStan types what a macro gives back as `mixed`. Both give back what their
 * callback does, except a resource, which they turn into an array, so this extension tells
 * PHPStan exactly that.
 */
final readonly class CacheMacroTypeExtension implements DynamicMethodReturnTypeExtension
{
    private const array MACROS = ['rememberWithTtl', 'rememberUnlessEmpty'];

    /**
     * @param  class-string  $class
     */
    public function __construct(private string $class) {}

    public function getClass(): string
    {
        return $this->class;
    }

    public function isMethodSupported(MethodReflection $methodReflection): bool
    {
        return in_array($methodReflection->getName(), self::MACROS, true);
    }

    public function getTypeFromMethodCall(
        MethodReflection $methodReflection,
        MethodCall $methodCall,
        Scope $scope
    ): ?Type {
        $callback = collect($methodCall->getArgs())->get(1);

        if (is_null($callback)) {
            return null;
        }

        $callbackType = $scope->getType($callback->value);

        $isCallable = $callbackType->isCallable();

        if (! $isCallable->yes()) {
            return null;
        }

        $returnType = collect($callbackType->getCallableParametersAcceptors($scope))
            ->first()
            ?->getReturnType();

        $resource = new ObjectType(JsonResource::class);

        return isset($returnType) && $resource->isSuperTypeOf($returnType)->yes()
            ? new ArrayType(new MixedType, new MixedType)
            : $returnType;
    }
}
