import type { PageEnum } from '@/types/app/enums/PageEnum';

export interface NavigationPagesInterface {
    name: string;
    url: string;
    page: PageEnum;
}
