<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Support\Enumerable;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\ErrorType;
use PHPStan\Type\ObjectType;

/**
 * toArray() only differs from all() when an item can be an object, which it turns into an array.
 * Rector changes the calls whose type it is sure of; this reports the ones it leaves.
 *
 * @implements Rule<MethodCall>
 */
final class NoToArrayWhereAllRule implements Rule
{
    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (! $node->name instanceof Identifier || $node->name->toString() !== 'toArray') {
            return [];
        }

        $collectionType = $scope->getType($node->var);

        $isCollection = new ObjectType(Enumerable::class)
            ->isSuperTypeOf($collectionType)
            ->yes();

        $itemType = $collectionType->getTemplateType(Enumerable::class, 'TValue');

        $neverHoldsAnObject = ! $itemType instanceof ErrorType
            && $itemType->isObject()->no();

        return $isCollection && $neverHoldsAnObject
            ? [
                RuleErrorBuilder::message('toArray() gives the same as all() here, so all() is used.')
                    ->identifier('realEstate.toArrayWhereAll')
                    ->build(),
            ]
            : [];
    }
}
