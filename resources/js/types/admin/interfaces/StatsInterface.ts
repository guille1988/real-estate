import type { ChangeTypeEnum } from '@/types/admin/enums/ChangeTypeEnum';

export interface StatsInterface {
    name: string;
    stat: string;
    previousStat: string;
    change: null | string;
    changeType: null | ChangeTypeEnum;
}
