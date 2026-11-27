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

    /*
     * Returns the special price for the pricing detail category.
     */
    public function getSpecialPrice(): string
    {
        return match ($this) {
            self::AdditionalFees => 'Varies',
            self::MonthlyExpenses => 'If Applicable',
            default => 'N/A'
        };
    }
}
