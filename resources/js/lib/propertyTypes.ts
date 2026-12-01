import { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export const propertyTypeLabels: Record<PropertyTypeEnum, TranslationKeyType> =
    {
        [PropertyTypeEnum.Apartment]: 'enums.property_types.apartment',
        [PropertyTypeEnum.House]: 'enums.property_types.house',
        [PropertyTypeEnum.Loft]: 'enums.property_types.loft',
        [PropertyTypeEnum.Villa]: 'enums.property_types.villa',
    };
