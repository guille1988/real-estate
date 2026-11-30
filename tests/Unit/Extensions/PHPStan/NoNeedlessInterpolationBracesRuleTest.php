<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoNeedlessInterpolationBracesRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports the braces around a variable or a property that nothing glued to it needs, and none that are needed', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoNeedlessInterpolationBracesRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/interpolation-braces.php',
    );

    $sorted = $lines
        ->sort()
        ->values();

    expect($sorted->all())->toBe([11, 12, 13, 15]);
});
