import type { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';

export interface ShowPropertyMessageInterface {
    uuid: string;
    firstName: string;
    lastName: string;
    email: string;
    phone: string;
    bathrooms: number;
    bedrooms: number;
    location: string;
    propertyType: PropertyTypeEnum;
    budget: PropertyMessageBudgetEnum;
    message: string;
    readAt: null | string;
    createdAt: null | string;
    updatedAt: null | string;
}
