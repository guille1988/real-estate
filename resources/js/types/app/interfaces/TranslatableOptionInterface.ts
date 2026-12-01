import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface TranslatableOptionInterface<Value> {
    value: Value;
    label: TranslationKeyType;
}
