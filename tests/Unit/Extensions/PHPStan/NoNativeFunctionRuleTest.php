<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoNativeFunctionRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports every native function that Laravel replaces and every sprintf, and none of Laravel, of arrays or without a replacement', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoNativeFunctionRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/native-function.php',
    );

    $sorted = $lines
        ->sort()
        ->values();

    expect($sorted->all())->toBe([7, 8, 9, 10, 11, 12]);
});
