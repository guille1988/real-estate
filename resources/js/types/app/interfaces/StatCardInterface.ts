import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface StatCardInterface {
    id: number;
    stat: string;
    description: TranslationKeyType;
}
