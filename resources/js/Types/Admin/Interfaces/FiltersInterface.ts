import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

export interface FiltersInterface {
    filters: Record<string, OptionInterface<number | string>[]>;
}
