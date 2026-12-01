import type { ContentModalItemInterface } from '@/types/app/interfaces/ContentModalItemInterface';

export interface FaqInterface {
    key: string;
    title: string;
    description: string;
    items: ContentModalItemInterface[];
}
