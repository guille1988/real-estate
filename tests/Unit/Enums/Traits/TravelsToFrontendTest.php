<?php

declare(strict_types=1);

use App\Enums\PricingDetailCategoryEnum;
use App\Enums\PropertyLocationEnum;

it('writes the value of a case in camelCase for the frontend.', function (): void {
    expect(PropertyLocationEnum::NewYork->toFrontend())->toBe('newYork')
        ->and(PropertyLocationEnum::Austin->toFrontend())->toBe('austin');
});

it('finds the case of the value the frontend sends in camelCase.', function (): void {
    expect(PropertyLocationEnum::fromFrontend('newYork'))->toBe(PropertyLocationEnum::NewYork)
        ->and(PricingDetailCategoryEnum::fromFrontend('totalInitialCosts'))->toBe(PricingDetailCategoryEnum::TotalInitialCosts);
});

it('lists the values of every case as the frontend writes them.', function (): void {
    expect(PricingDetailCategoryEnum::frontendValues())->toBe(['additionalFees', 'monthlyCosts', 'totalInitialCosts', 'monthlyExpenses']);
});
