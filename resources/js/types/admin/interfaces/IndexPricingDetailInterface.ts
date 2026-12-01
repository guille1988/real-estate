import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';

export interface IndexPricingDetailInterface {
    uuid: string;
    name: string;
    category: PricingDetailCategoryEnum;
    price: string;
    propertyTitle: string;
    propertyLowQualityImage: string | null;
    propertyHighQualityImage: string | null;
}
