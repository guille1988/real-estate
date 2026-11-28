import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

export interface SearchFilterCardInterface {
    id: number;
    icon: string;
    label: string;
    options: OptionInterface<number[] | string | boolean>[];
}
