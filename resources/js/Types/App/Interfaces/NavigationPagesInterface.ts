import type { PageEnum } from '@/Types/App/Enums/PageEnum';

export interface NavigationPagesInterface {
    name: string;
    url: string;
    page: PageEnum;
}
