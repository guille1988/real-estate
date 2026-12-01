import type { Component } from 'vue';

import type { AppearanceEnum } from '@/types/app/enums/AppearanceEnum';
import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface AppearanceOptionInterface {
    value: AppearanceEnum;
    label: TranslationKeyType;
    icon: Component;
}
