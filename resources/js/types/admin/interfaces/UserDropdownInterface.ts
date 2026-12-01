import type { FormMethodEnum } from '@/types/admin/enums/FormMethodEnum';
import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface UserDropdownInterface {
    name: TranslationKeyType;
    route: string;
    method?: FormMethodEnum;
}
