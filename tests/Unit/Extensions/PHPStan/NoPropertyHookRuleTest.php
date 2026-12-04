<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoPropertyHookRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports every get and set hook of a property, and none on a plain property', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoPropertyHookRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/property-hook.php',
    );

    $sorted = $lines
        ->sort()
        ->values();

    expect($sorted->all())->toBe([8, 9, 16]);
});
