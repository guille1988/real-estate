<?php

declare(strict_types=1);

namespace Tests\Support;

use Illuminate\Support\Collection;
use PhpParser\Node;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/*
 * Runs one of the project's PHPStan rules with PHPStan's real analyser, Larastan and the
 * project's extensions loaded, so a test sees what the project's analysis would report on a
 * fixture.
 */
/**
 * @extends RuleTestCase<Rule<covariant Node>>
 */
final class ProjectRuleAnalysis extends RuleTestCase
{
    /** @var Rule<covariant Node> */
    private Rule $rule;

    /**
     * @template TNode of Node
     *
     * @param  Rule<TNode>  $rule
     * @return Collection<int, int|null>
     */
    public static function linesReportedBy(Rule $rule, string $fixture): Collection
    {
        $analysis = new self('linesReportedBy');
        $analysis->rule = $rule;

        return collect($analysis->gatherAnalyserErrors([$fixture]))
            ->map->getLine()
            ->values();
    }

    /**
     * @return list<string>
     */
    public static function getAdditionalConfigFiles(): array
    {
        return [
            __DIR__.'/../../vendor/larastan/larastan/extension.neon',
            __DIR__.'/../../app/Extensions/PHPStan/extension.neon',
        ];
    }

    /**
     * @return Rule<covariant Node>
     */
    protected function getRule(): Rule
    {
        return $this->rule;
    }
}
