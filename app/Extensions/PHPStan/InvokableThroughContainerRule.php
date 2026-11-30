<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Closure;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;
use PHPStan\Type\ObjectType;

/**
 * A class with __invoke() is run through the container, `app()->call(AdminSeeder::class)`, which builds it and
 * gives its __invoke() what it asks for. It is never called by hand: `->__invoke()`, `app(AdminSeeder::class)()`
 * or `$seeder()`. A closure is still called as a function. PHPStan also reads `$object?->__invoke()` as a plain
 * method call, so it is reported once.
 *
 * @implements Rule<CallLike>
 */
final class InvokableThroughContainerRule implements Rule
{
    public function getNodeType(): string
    {
        return CallLike::class;
    }

    /**
     * @return list<IdentifierRuleError>
     *
     * @throws ShouldNotHappenException
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $callsInvokeByName = $node instanceof MethodCall
            && $node->name instanceof Identifier
            && $node->name->toLowerString() === '__invoke';

        $callsObjectAsFunction = $node instanceof FuncCall
            && $node->name instanceof Expr
            && $this->isInvokableObject($scope, $node->name);

        if (! $callsInvokeByName && ! $callsObjectAsFunction) {
            return [];
        }

        return [
            RuleErrorBuilder::message('A class with __invoke() is run with app()->call(TheClass::class), never called by hand.')
                ->identifier('realEstate.invokableThroughContainer')
                ->build(),
        ];
    }

    private function isInvokableObject(Scope $scope, Expr $callee): bool
    {
        $type = $scope->getType($callee);
        $isClosure = new ObjectType(Closure::class)
            ->isSuperTypeOf($type)
            ->yes();

        return $type->isObject()->yes() && ! $isClosure;
    }
}
