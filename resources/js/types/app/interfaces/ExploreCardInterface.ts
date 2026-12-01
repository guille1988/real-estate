import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface ExploreCardInterface {
    id: number;
    image: string;
    alt: TranslationKeyType;
    isSplit: boolean;
}
