import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { PricingCardInterface } from '@/types/app/interfaces/PricingCardInterface';
import type { PropertyAmenityInterface } from '@/types/app/interfaces/PropertyAmenityInterface';
import type { PropertyImageInterface } from '@/types/app/interfaces/PropertyImageInterface';

export interface ShowPropertyInterface {
    uuid: string;
    title: string;
    description: string;
    address: string;
    price: string;
    type: PropertyTypeEnum;
    bathrooms: string;
    bedrooms: string;
    area: string;
    amenities: PropertyAmenityInterface[];
    images: PropertyImageInterface[];
    pricingDetails: PricingCardInterface[];
}
