import type { SocialLinkIconEnum } from '@/types/app/enums/SocialLinkIconEnum';

export interface SocialLinkInterface {
    id: number;
    icon: SocialLinkIconEnum;
    label: string;
    url: string;
}
