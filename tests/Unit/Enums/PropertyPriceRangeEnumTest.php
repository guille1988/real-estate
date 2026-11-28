<?php

declare(strict_types=1);

use App\Enums\PropertyPriceRangeEnum;
use Illuminate\Support\Collection;

it('closes every range but the last one, which has no top.', function (): void {
    $ranges = collect(PropertyPriceRangeEnum::cases());

    $ranges->each(function (PropertyPriceRangeEnum $range) use ($ranges): void {
        expect($range->collect())
            ->toHaveCount($range === $ranges->last() ? 1 : 2);
    });
});

it('starts every closed range below where it ends.', function (PropertyPriceRangeEnum $range): void {
    expect($range->collect()->firstOrFail())
        ->toBeLessThan($range->collect()->reverse()->firstOrFail());
})->with(collect(PropertyPriceRangeEnum::cases())->filter(fn (PropertyPriceRangeEnum $range): bool => $range->collect()->count() > 1)->values()->toArray());

it('starts every range where the one before it ends, leaving no gap and no overlap.', function (): void {
    collect(PropertyPriceRangeEnum::cases())
        ->sliding()
        ->each(function (Collection $pair): void {
            $previous = $pair->firstOrFail();
            $next = $pair->reverse()->firstOrFail();

            expect($next->collect()->firstOrFail())
                ->toBe($previous->collect()->reverse()->firstOrFail());
        });
});
