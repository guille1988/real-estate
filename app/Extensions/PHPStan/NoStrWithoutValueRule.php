<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * str() always starts from the value it changes, str($name)->upper(), so every chain reads the same way.
 * Without a value it only generates one (str()->uuid(), str()->random(64)) or controls how tests generate it.
 *
 * @implements Rule<MethodCall>
 */
final class NoStrWithoutValueRule implements Rule
{
    /** @var list<string> */
    private array $generators = [
        'createRandomStringsNormally',
        'createRandomStringsUsing',
        'createRandomStringsUsingSequence',
        'createUlidsNormally',
        'createUlidsUsing',
        'createUlidsUsingSequence',
        'createUuidsNormally',
        'createUuidsUsing',
        'createUuidsUsingSequence',
        'freezeUlids',
        'freezeUuids',
        'orderedUuid',
        'password',
        'random',
        'ulid',
        'uuid',
        'uuid7',
    ];

    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $startsWithoutValue = $node->var instanceof FuncCall
            && $node->var->name instanceof Name
            && $node->var->name->toLowerString() === 'str'
            && $node->var->getArgs() === [];

        $generatesAValue = $node->name instanceof Identifier
            && in_array($node->name->toString(), $this->generators, true);

        return $startsWithoutValue && ! $generatesAValue
            ? [
                RuleErrorBuilder::message('str() starts from the value it changes: str($value)->method(), never str()->method($value).')
                    ->identifier('realEstate.strWithoutValue')
                    ->build(),
            ]
            : [];
    }
}
