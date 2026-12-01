import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';

export interface ShowPropertyInterface {
    uuid: string;
    title: string;
    caption: string;
    description: string;
    address: string;
    price: string;
    type: PropertyTypeEnum;
    bathrooms: string;
    bedrooms: string;
    area: string;
    isFeatured: boolean;
    createdAt: null | string;
    updatedAt: null | string;
    location: string;
}
