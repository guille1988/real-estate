import { SelectFilterOptionType } from '@/Types/Admin/Types/SelectFilterOptionType';

export interface FiltersInterface {
    filters: Record<string, SelectFilterOptionType[]>;
}
