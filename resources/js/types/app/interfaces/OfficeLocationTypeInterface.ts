import type { OfficeLocationTypeEnum } from '@/types/app/enums/OfficeLocationTypeEnum';
import type { OfficeKeyType } from '@/types/app/types/OfficeKeyType';
import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface OfficeLocationTypeInterface {
    value: OfficeLocationTypeEnum;
    label: TranslationKeyType;
    offices: OfficeKeyType[];
}
