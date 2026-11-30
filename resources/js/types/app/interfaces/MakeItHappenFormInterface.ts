import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';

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
    captchaToken: string;
}
