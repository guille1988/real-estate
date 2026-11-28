import type { FormMethodEnum } from '@/types/admin/enums/FormMethodEnum';

export interface UserDropdownInterface {
    name: string;
    route: string;
    method?: FormMethodEnum;
}
