<?php

declare(strict_types=1);

use Tests\Support\ProjectTypeInference;

it('makes PHPStan infer every type declared in the collection fixture', function (): void {
    $assertions = ProjectTypeInference::gatherAssertTypes(__DIR__.'/../../../Fixtures/PHPStan/collection-to-array.php');

    $mismatches = array_filter(
        $assertions,
        fn (array $assertion): bool => data_get($assertion, 2) !== data_get($assertion, 3),
    );

    expect($assertions)->toHaveCount(5)
        ->and($mismatches)->toBeEmpty();
});
