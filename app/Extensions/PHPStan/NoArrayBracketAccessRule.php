<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use PhpParser\Node;
use PhpParser\Node\Expr\ArrayDimFetch;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;

/**
 * An array is never read or written with brackets: data_get() and data_set()
 * read and write it, and a list that grows is a collection that pushes.
 *
 * @implements Rule<ArrayDimFetch>
 */
final class NoArrayBracketAccessRule implements Rule
{
    public function getNodeType(): string
    {
        return ArrayDimFetch::class;
    }

    /**
     * @return list<IdentifierRuleError>
     *
     * @throws ShouldNotHappenException
     */
    public function processNode(Node $node, Scope $scope): array
    {
        return [
            RuleErrorBuilder::message('An array is read with data_get() and written with data_set(), never with brackets.')
                ->identifier('realEstate.arrayBracketAccess')
                ->build(),
        ];
    }
}
