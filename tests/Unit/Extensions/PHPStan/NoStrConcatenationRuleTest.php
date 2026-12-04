<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoStrConcatenationRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports a dot glued to a value built with str(), never append(), prepend() or a plain string', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoStrConcatenationRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/str-concatenation.php',
    );

    expect($lines->all())->toBe([7, 8, 9]);
});
