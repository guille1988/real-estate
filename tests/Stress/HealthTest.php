<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;

use function Pest\Stressless\stress;

it('answers the health check under load without failing and within a quarter of a second', function (): void {
    $url = url('up');

    // The first request compiles the health page; under load several workers would race to compile it at once.
    Http::get($url)->throw();

    $result = stress($url)
        ->concurrently(5)
        ->for(5)
        ->seconds();

    $requests = $result->requests();

    expect($requests->failed()->count())->toBe(0)
        ->and($requests->duration()->med())->toBeLessThan(250.0);
});
