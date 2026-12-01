import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

import type { FooterLinkInterface } from './FooterLinkInterface';

export interface FooterCategoryInterface {
    id: number;
    title: TranslationKeyType;
    links: FooterLinkInterface[];
}
