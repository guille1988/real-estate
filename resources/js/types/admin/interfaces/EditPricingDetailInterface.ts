import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';

export interface EditPricingDetailInterface {
    [key: string]: number | string | PricingDetailCategoryEnum;
    uuid: string;
    name: string;
    category: PricingDetailCategoryEnum;
    description: string;
    price: number;
    property: string;
}
