<?php

declare(strict_types=1);

use App\Extensions\PHPStan\InvokableThroughContainerRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports a class with __invoke() called by hand, and neither app()->call() nor a closure called as a function', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(InvokableThroughContainerRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/invokable-through-container.php',
    );

    $sorted = $lines
        ->sort()
        ->values();

    expect($sorted->all())->toBe([15, 16, 17, 18, 19]);
});
