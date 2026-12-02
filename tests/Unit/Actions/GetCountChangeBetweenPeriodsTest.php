<?php

declare(strict_types=1);

use App\Actions\GetCountChangeBetweenPeriods;

it('returns 0 percent when both periods are 0', function (): void {
    $result = app(GetCountChangeBetweenPeriods::class)->execute(0, 0);

    expect($result)
        ->toBe('0%');
});

it('returns 100 percent when the previous period is 0 and the current is greater than 0', function (): void {
    $result = app(GetCountChangeBetweenPeriods::class)->execute(5, 0);

    expect($result)
        ->toBe('100%');
});

it('calculates the percentage correctly when the previous period is greater than 0', function (): void {
    $result = app(GetCountChangeBetweenPeriods::class)->execute(15, 10);

    expect($result)->toBe('50%');
});
