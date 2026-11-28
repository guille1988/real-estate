<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoArrayBracketAccessRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports every read, write and append with brackets, and none through data_get or data_set', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoArrayBracketAccessRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/array-bracket-access.php',
    );

    expect($lines->toArray())->toBe([8, 9, 10, 11]);
});
