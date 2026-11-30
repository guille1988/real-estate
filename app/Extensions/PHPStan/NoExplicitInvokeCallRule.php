<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;

/**
 * An invokable object is called as a function, `app(AdminSeeder::class)()` or `$seeder()`, never through
 * `->__invoke()`. `parent::__invoke()` is not a call on an object, so it stays. PHPStan also reads
 * `$object?->__invoke()` as a plain method call, so that one node covers both.
 *
 * @implements Rule<MethodCall>
 */
final class NoExplicitInvokeCallRule implements Rule
{
    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    /**
     * @return list<IdentifierRuleError>
     *
     * @throws ShouldNotHappenException
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (! $node->name instanceof Identifier || $node->name->toLowerString() !== '__invoke') {
            return [];
        }

        return [
            RuleErrorBuilder::message('An invokable object is called as a function: $object(), not $object->__invoke().')
                ->identifier('realEstate.explicitInvokeCall')
                ->build(),
        ];
    }
}
