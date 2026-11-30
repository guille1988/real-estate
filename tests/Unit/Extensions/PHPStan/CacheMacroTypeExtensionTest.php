<?php

declare(strict_types=1);

use Tests\Support\ProjectTypeInference;

it('makes PHPStan infer what each cache macro gives back from its callback, an array for a resource, and mixed without one', function (): void {
    $assertions = ProjectTypeInference::gatherAssertTypes(__DIR__.'/../../../Fixtures/PHPStan/cache-macro.php');

    $mismatches = array_filter(
        $assertions,
        fn (array $assertion): bool => data_get($assertion, 2) !== data_get($assertion, 3),
    );

    expect($assertions)->toHaveCount(10)
        ->and($mismatches)->toBeEmpty();
});
