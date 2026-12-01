import type { PageEnum } from '@/types/app/enums/PageEnum';
import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface NavigationPagesInterface {
    name: TranslationKeyType;
    url: string;
    page: PageEnum;
}
