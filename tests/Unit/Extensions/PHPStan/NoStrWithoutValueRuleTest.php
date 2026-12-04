<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoStrWithoutValueRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports str() without the value it changes, never one that generates a value', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoStrWithoutValueRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/str-without-value.php',
    );

    expect($lines->all())->toBe([7, 8]);
});
