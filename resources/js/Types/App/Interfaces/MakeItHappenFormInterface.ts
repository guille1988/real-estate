import type { PropertyLocationEnum } from '@/Types/App/Enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';

export interface MakeItHappenFormInterface {
    [key: string]: null | boolean | number | string;
    firstName: string;
    lastName: string;
    email: string;
    phone: string;
    location: PropertyLocationEnum | null;
    propertyType: PropertyTypeEnum | null;
    bathrooms: number | null;
    bedrooms: number | null;
    budget: string;
    message: string;
    termsAgreed: boolean;
}
