<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoUntypedConfigRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports every configuration value read or set without a type, and none read with one or set with set()', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoUntypedConfigRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/untyped-config.php',
    );

    $sorted = $lines
        ->sort()
        ->values();

    expect($sorted->all())->toBe([7, 8, 9, 10]);
});
