<?php

declare(strict_types=1);

use App\Extensions\PHPStan\NoExplicitInvokeCallRule;
use Tests\Support\ProjectRuleAnalysis;

it('reports every call of __invoke() through an object, and none when the object is called as a function', function (): void {
    $lines = ProjectRuleAnalysis::linesReportedBy(
        app(NoExplicitInvokeCallRule::class),
        __DIR__.'/../../../Fixtures/PHPStan/explicit-invoke-call.php',
    );

    $sorted = $lines
        ->sort()
        ->values();

    expect($sorted->all())->toBe([13, 14, 25]);
});
