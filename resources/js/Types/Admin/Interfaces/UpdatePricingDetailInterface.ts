import type { PricingDetailCategoryEnum } from '@/Types/Admin/Enums/PricingDetailCategoryEnum';

export interface UpdatePricingDetailInterface {
    [key: string]: null | number | string | PricingDetailCategoryEnum;
    name: string;
    category: PricingDetailCategoryEnum;
    description: string;
    price: number | null;
    property: string | null;
}
