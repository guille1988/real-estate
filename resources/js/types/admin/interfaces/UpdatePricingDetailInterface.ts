import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';

export interface UpdatePricingDetailInterface {
    [key: string]: null | number | string | PricingDetailCategoryEnum;
    name: string;
    category: PricingDetailCategoryEnum;
    description: string;
    price: number | null;
    property: string | null;
}
