import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';

export interface IndexPropertyInterface {
    uuid: string;
    bedrooms: number;
    bathrooms: number;
    type: PropertyTypeEnum;
    image: string;
    title: string;
    price: string;
    isFeatured: boolean;
}
