import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

export interface SearchFilterCardInterface {
    id: number;
    icon: string;
    label: string;
    options: OptionInterface<number[] | string | boolean>[];
}
