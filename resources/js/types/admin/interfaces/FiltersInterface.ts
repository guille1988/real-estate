import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

export interface FiltersInterface {
    filters: Record<string, OptionInterface<number | string>[]>;
}
