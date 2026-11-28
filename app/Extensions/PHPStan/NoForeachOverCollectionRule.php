<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Support\Enumerable;
use PhpParser\Node;
use PhpParser\Node\Stmt\Foreach_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\ObjectType;

/**
 * A collection is walked with its own methods (each, map, filter, flatMap);
 * foreach is only for a native array.
 *
 * @implements Rule<Foreach_>
 */
final class NoForeachOverCollectionRule implements Rule
{
    public function getNodeType(): string
    {
        return Foreach_::class;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $iteratedType = $scope->getType($node->expr);
        $isCollection = new ObjectType(Enumerable::class)
            ->isSuperTypeOf($iteratedType)
            ->yes();

        return $isCollection
            ? [
                RuleErrorBuilder::message('A collection is walked with its own methods (each, map, filter), never with foreach.')
                    ->identifier('realEstate.foreachOverCollection')
                    ->build(),
            ]
            : [];
    }
}
