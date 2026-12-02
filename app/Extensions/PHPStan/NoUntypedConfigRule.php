<?php

declare(strict_types=1);

namespace App\Extensions\PHPStan;

use Illuminate\Support\Facades\Config;
use PhpParser\Node;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;

/**
 * A configuration value is read with its type, config()->string('app.name'), ->integer(), ->boolean(),
 * ->float(), ->array() or ->collection(), so what comes back is what the code expects, and it is set with config()->set().
 * config('app.name'), config()->get(), Config::get() and config([...]) give or take a value of no type.
 *
 * @implements Rule<CallLike>
 */
final class NoUntypedConfigRule implements Rule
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
        $isConfigWithArguments = $this->isConfigHelper($node) && $node->getArgs() !== [];

        $isGetOfTheHelper = $node instanceof MethodCall
            && $this->isMethod($node->name, 'get')
            && $this->isConfigHelper($node->var);

        $isGetOfTheFacade = $node instanceof StaticCall
            && $node->class instanceof Name
            && $node->class->toString() === Config::class
            && $this->isMethod($node->name, 'get');

        if (! $isConfigWithArguments && ! $isGetOfTheHelper && ! $isGetOfTheFacade) {
            return [];
        }

        return [
            RuleErrorBuilder::message('A configuration value is read typed, config()->string(), ->integer(), ->boolean(), ->float(), ->array() or ->collection(), and set with config()->set().')
                ->identifier('realEstate.untypedConfig')
                ->build(),
        ];
    }

    /**
     * @phpstan-assert-if-true FuncCall $node
     */
    private function isConfigHelper(Node $node): bool
    {
        return $node instanceof FuncCall
            && $node->name instanceof Name
            && $node->name->toLowerString() === 'config';
    }

    private function isMethod(Node $name, string $method): bool
    {
        return $name instanceof Identifier && $name->toLowerString() === $method;
    }
}
