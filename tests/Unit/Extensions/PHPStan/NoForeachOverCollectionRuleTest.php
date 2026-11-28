<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoForeachOverCollectionRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports a foreach over a collection, never one over a native array', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoForeachOverCollectionRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/foreach-over-collection.php',
    );

    expect($lines->toArray())->toBe([10]);
});
