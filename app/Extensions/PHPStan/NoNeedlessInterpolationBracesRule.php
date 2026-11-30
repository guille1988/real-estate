<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Stringable;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\InterpolatedString;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;

/**
 * A variable or a property inside a string is written without braces, unless what follows it
 * would otherwise be read as part of its name, an index or another property.
 *
 * @implements Rule<InterpolatedString>
 */
final class NoNeedlessInterpolationBracesRule implements Rule
{
    public function getNodeType(): string
    {
        return InterpolatedString::class;
    }

    /**
     * @return list<IdentifierRuleError>
     *
     * @throws ShouldNotHappenException
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $code = str(File::get($scope->getFile()));

        $errors = collect($node->parts)
            ->filter(fn (Node $part): bool => $this->isPlainName($part) && $this->hasNeedlessBraces($part, $code))
            ->map(function (Expr $part): IdentifierRuleError {
                return RuleErrorBuilder::message('A variable or a property is written in a string without braces when nothing glued to it needs them.')
                    ->identifier('realEstate.needlessInterpolationBraces')
                    ->line($part->getStartLine())
                    ->build();
            });

        return array_values($errors->all());
    }

    /**
     * @phpstan-assert-if-true Expr $part
     */
    private function isPlainName(Node $part): bool
    {
        return match (true) {
            $part instanceof Variable => is_string($part->name),
            $part instanceof PropertyFetch => $part->var instanceof Variable && is_string($part->var->name) && $part->name instanceof Identifier,
            default => false,
        };
    }

    private function hasNeedlessBraces(Expr $part, Stringable $code): bool
    {
        $start = $part->getStartFilePos();
        $end = $part->getEndFilePos();

        if ($start < 1 || $code->charAt($start - 1) !== '{' || $code->charAt($end + 1) !== '}') {
            return false;
        }

        $next = $code->charAt($end + 2);

        return $next === false || ! str($next)->test('/[A-Za-z0-9_\[\-]/');
    }
}
