<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum PricingDetailCategoryEnum: string
{
    use TravelsToFrontend;

    case AdditionalFees = 'additional_fees';
    case MonthlyCosts = 'monthly_costs';
    case TotalInitialCosts = 'total_initial_costs';
    case MonthlyExpenses = 'monthly_expenses';

    public function title(): string
    {
        return match ($this) {
            self::AdditionalFees => __('enums.pricing_detail_categories.additional_fees'),
            self::MonthlyCosts => __('enums.pricing_detail_categories.monthly_costs'),
            self::TotalInitialCosts => __('enums.pricing_detail_categories.total_initial_costs'),
            self::MonthlyExpenses => __('enums.pricing_detail_categories.monthly_expenses'),
        };
    }

    public function getSpecialPrice(): string
    {
        return match ($this) {
            self::AdditionalFees => __('enums.special_prices.varies'),
            self::MonthlyExpenses => __('enums.special_prices.if_applicable'),
            default => __('enums.special_prices.not_available'),
        };
    }
}
