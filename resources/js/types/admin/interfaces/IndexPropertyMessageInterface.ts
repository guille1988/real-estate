import type { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';

export interface IndexPropertyMessageInterface {
    uuid: string;
    firstName: string;
    lastName: string;
    email: string;
    bathrooms: number;
    bedrooms: number;
    propertyType: PropertyTypeEnum;
    budget: PropertyMessageBudgetEnum;
    readAt: null | string;
}
