import type { PricingDetailCategoryEnum } from '@/Types/Admin/Enums/PricingDetailCategoryEnum';
import type { PricingDetailInterface } from '@/Types/Admin/Interfaces/PricingDetailInterface';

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
