export enum PropertyMessageBudgetEnum {
    Under100000 = 'under-100000',
    Between100000And250000 = '100000-250000',
    Between250000And500000 = '250000-500000',
    Between500000And750000 = '500000-750000',
    Between750000And1000000 = '750000-1000000',
    MoreThan1000000 = '1000000-plus',
}

export const PropertyMessageBudgetColors: Record<
    PropertyMessageBudgetEnum,
    string
> = {
    [PropertyMessageBudgetEnum.Under100000]: 'green',
    [PropertyMessageBudgetEnum.Between100000And250000]: 'indigo',
    [PropertyMessageBudgetEnum.Between250000And500000]: 'yellow',
    [PropertyMessageBudgetEnum.Between500000And750000]: 'purple',
    [PropertyMessageBudgetEnum.Between750000And1000000]: 'red',
    [PropertyMessageBudgetEnum.MoreThan1000000]: 'white',
};

export const PropertyMessageBudgetLabels: Record<
    PropertyMessageBudgetEnum,
    string
> = {
    [PropertyMessageBudgetEnum.Under100000]: 'Under $100,000',
    [PropertyMessageBudgetEnum.Between100000And250000]: '$100,000 - $250,000',
    [PropertyMessageBudgetEnum.Between250000And500000]: '$250,000 - $500,000',
    [PropertyMessageBudgetEnum.Between500000And750000]: '$500,000 - $750,000',
    [PropertyMessageBudgetEnum.Between750000And1000000]:
        '$750,000 - $1,000,000',
    [PropertyMessageBudgetEnum.MoreThan1000000]: 'More than $1,000,000',
};
