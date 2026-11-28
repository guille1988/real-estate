import type { PropertyMessageBudgetEnum } from '@/Types/App/Enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';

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
