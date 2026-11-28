import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';
import type { PricingDetailInterface } from '@/types/admin/interfaces/PricingDetailInterface';

export interface StorePricingDetailInterface {
    [key: string]:
        | null
        | string
        | PricingDetailCategoryEnum
        | PricingDetailInterface[];
    property: string | null;
    category: null | PricingDetailCategoryEnum;
    pricingDetails: PricingDetailInterface[];
}
