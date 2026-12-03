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
 * macros, and PHPStan types what a macro gives back as `mixed`. Both give back exactly what
 * their callback does, so this extension tells PHPStan that.
 */
final class CacheMacroTypeExtension implements DynamicMethodReturnTypeExtension
{
    /** @var list<string> */
    private array $macros = ['rememberWithTtl', 'rememberUnlessEmpty'];

    /**
     * @param  class-string  $class
     */
    public function __construct(private readonly string $class) {}

    public function getClass(): string
    {
        return $this->class;
    }

    public function isMethodSupported(MethodReflection $methodReflection): bool
    {
        return in_array($methodReflection->getName(), $this->macros, true);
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

        return collect($callbackType->getCallableParametersAcceptors($scope))
            ->first()
            ?->getReturnType();
    }
}
