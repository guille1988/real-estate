<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoToArrayWhereAllRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports toArray() on a collection that can never hold an object, and none where it can or on all()', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoToArrayWhereAllRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/to-array-where-all.php',
    );

    expect($lines->all())->toBe([11, 12, 13, 14]);
});
