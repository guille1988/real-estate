<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use PhpParser\Node;
use PhpParser\Node\PropertyHook;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;

/**
 * The application is written without the get and set hooks of PHP 8.4: a value is a plain
 * property, a constant when it never changes, or a method.
 *
 * @implements Rule<PropertyHook>
 */
final class NoPropertyHookRule implements Rule
{
    public function getNodeType(): string
    {
        return PropertyHook::class;
    }

    /**
     * @return list<IdentifierRuleError>
     *
     * @throws ShouldNotHappenException
     */
    public function processNode(Node $node, Scope $scope): array
    {
        return [
            RuleErrorBuilder::message('A property has no get or set hook: use a plain property, a constant or a method.')
                ->identifier('realEstate.propertyHook')
                ->build(),
        ];
    }
}
