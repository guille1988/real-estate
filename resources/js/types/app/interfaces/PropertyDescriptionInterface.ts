import type { Component } from 'vue';

import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface PropertyDescriptionInterface {
    id: number;
    icon: Component;
    title: TranslationKeyType;
    description: string;
}
