import type { Component } from 'vue';

import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

export interface SidebarNavigationInterface {
    name: TranslationKeyType;
    route: string;
    icon: Component;
    current: boolean;
}
