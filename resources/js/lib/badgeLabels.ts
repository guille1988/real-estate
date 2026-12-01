import { t } from '@/lib/translations';
import { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';
import { ContactMessageInquiryTypeEnum } from '@/types/app/enums/ContactMessageInquiryTypeEnum';
import { ContactMessageSourceEnum } from '@/types/app/enums/ContactMessageSourceEnum';
import { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

// The names the badges of the panel give to the values of the enums the backend sends as they are.
export const inquiryTypeLabels: Record<
    ContactMessageInquiryTypeEnum,
    TranslationKeyType
> = {
    [ContactMessageInquiryTypeEnum.Buy]: 'enums.inquiry_types.buy',
    [ContactMessageInquiryTypeEnum.Sell]: 'enums.inquiry_types.sell',
    [ContactMessageInquiryTypeEnum.Rent]: 'enums.inquiry_types.rent',
    [ContactMessageInquiryTypeEnum.Other]: 'enums.inquiry_types.other',
};

export const sourceLabels: Record<
    ContactMessageSourceEnum,
    TranslationKeyType
> = {
    [ContactMessageSourceEnum.Search]: 'enums.sources.search',
    [ContactMessageSourceEnum.Social]: 'enums.sources.social',
    [ContactMessageSourceEnum.Referral]: 'enums.sources.referral',
    [ContactMessageSourceEnum.Other]: 'enums.sources.other',
};

export const pricingDetailCategoryLabels: Record<
    PricingDetailCategoryEnum,
    TranslationKeyType
> = {
    [PricingDetailCategoryEnum.AdditionalFees]:
        'enums.pricing_detail_categories.additional_fees',
    [PricingDetailCategoryEnum.MonthlyCosts]:
        'enums.pricing_detail_categories.monthly_costs',
    [PricingDetailCategoryEnum.TotalInitialCosts]:
        'enums.pricing_detail_categories.total_initial_costs',
    [PricingDetailCategoryEnum.MonthlyExpenses]:
        'enums.pricing_detail_categories.monthly_expenses',
};

export const readLabel = (readAt: undefined | null | string): string =>
    t(
        readAt === undefined || readAt === null
            ? 'admin.messages.unread'
            : 'admin.messages.read',
    );

// The amounts are dollars, written the same in every language; only the words around them change.
export const budgetLabel = (budget: PropertyMessageBudgetEnum): string => {
    const labels: Record<PropertyMessageBudgetEnum, () => string> = {
        [PropertyMessageBudgetEnum.Under100000]: (): string =>
            t('enums.budgets.under', { amount: '$100,000' }),
        [PropertyMessageBudgetEnum.Between100000And250000]: (): string =>
            '$100,000 - $250,000',
        [PropertyMessageBudgetEnum.Between250000And500000]: (): string =>
            '$250,000 - $500,000',
        [PropertyMessageBudgetEnum.Between500000And750000]: (): string =>
            '$500,000 - $750,000',
        [PropertyMessageBudgetEnum.Between750000And1000000]: (): string =>
            '$750,000 - $1,000,000',
        [PropertyMessageBudgetEnum.MoreThan1000000]: (): string =>
            t('enums.budgets.more_than', { amount: '$1,000,000' }),
    };

    return labels[budget]();
};
