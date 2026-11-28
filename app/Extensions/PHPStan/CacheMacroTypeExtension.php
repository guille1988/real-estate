<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\Type;

/*
 * AppServiceProvider adds `rememberWithTtl()` and `rememberUnlessEmpty()` to the cache as
 * macros, and PHPStan types what a macro gives back as `mixed`. Both give back what their
 * callback does, so this extension tells PHPStan exactly that.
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

        if (! $callbackType->isCallable()->yes()) {
            return null;
        }

        return collect($callbackType->getCallableParametersAcceptors($scope))
            ->first()
            ?->getReturnType();
    }
}
