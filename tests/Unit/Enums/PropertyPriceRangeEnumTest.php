<?php

declare(strict_types=1);

use App\Enums\PropertyPriceRangeEnum;
use Illuminate\Support\Collection;

it('closes every range but the last one, which has no top', function (): void {
    $ranges = collect(PropertyPriceRangeEnum::cases());

    $ranges->each(function (PropertyPriceRangeEnum $range) use ($ranges): void {
        expect($range->collect())
            ->toHaveCount($range === $ranges->last() ? 1 : 2);
    });
});

it('starts every closed range below where it ends', function (PropertyPriceRangeEnum $range): void {
    $values = $range->collect();

    expect($values->firstOrFail())
        ->toBeLessThan($values->reverse()->firstOrFail());
})->with(function (): array {
    return collect(PropertyPriceRangeEnum::cases())
        ->filter(fn (PropertyPriceRangeEnum $range): bool => $range->collect()->count() > 1)
        ->values()
        ->all();
});

it('starts every range where the one before it ends, leaving no gap and no overlap', function (): void {
    collect(PropertyPriceRangeEnum::cases())
        ->sliding()
        ->each(function (Collection $pair): void {
            $previous = $pair->firstOrFail();
            $next = $pair->reverse()->firstOrFail();

            $previousValues = $previous->collect();

            expect($next->collect()->firstOrFail())
                ->toBe($previousValues->reverse()->firstOrFail());
        });
});
