export enum PricingDetailCategoryEnum {
    AdditionalFees = 'additionalFees',
    MonthlyCosts = 'monthlyCosts',
    TotalInitialCosts = 'totalInitialCosts',
    MonthlyExpenses = 'monthlyExpenses',
}

export const PricingDetailCategoryColors: Record<
    PricingDetailCategoryEnum,
    string
> = {
    [PricingDetailCategoryEnum.AdditionalFees]: 'green',
    [PricingDetailCategoryEnum.MonthlyCosts]: 'indigo',
    [PricingDetailCategoryEnum.TotalInitialCosts]: 'yellow',
    [PricingDetailCategoryEnum.MonthlyExpenses]: 'purple',
};
