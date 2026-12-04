<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Support\Stringable;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\ObjectType;

/**
 * A value built with str() goes on with append() and prepend(), so its chain says every step;
 * a dot glued to it mixes two ways of building one string.
 *
 * @implements Rule<Concat>
 */
final class NoStrConcatenationRule implements Rule
{
    public function getNodeType(): string
    {
        return Concat::class;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $gluesAValueOfStr = $this->isBuiltWithStr($node->left, $scope) || $this->isBuiltWithStr($node->right, $scope);

        return $gluesAValueOfStr
            ? [
                RuleErrorBuilder::message('A value built with str() goes on with append() or prepend(), never with a dot.')
                    ->identifier('realEstate.strConcatenation')
                    ->build(),
            ]
            : [];
    }

    private function isBuiltWithStr(Expr $part, Scope $scope): bool
    {
        $isStringable = new ObjectType(Stringable::class)
            ->isSuperTypeOf($scope->getType($part))
            ->yes();

        $chainStart = $part;

        while ($chainStart instanceof MethodCall || $chainStart instanceof NullsafeMethodCall) {
            $chainStart = $chainStart->var;
        }

        $startsWithStr = $chainStart instanceof FuncCall
            && $chainStart->name instanceof Name
            && $chainStart->name->toLowerString() === 'str';

        return $isStringable || $startsWithStr;
    }
}
