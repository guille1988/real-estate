import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';
import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface SearchFilterCardInterface {
    id: number;
    icon: string;
    label: TranslationKeyType;
    options: OptionInterface<number[] | string | boolean>[];
}
