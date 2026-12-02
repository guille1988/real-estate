import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

export interface DropdownInputInterface {
    id: string;
    label: string;
    placeholder: string;
    options: OptionInterface<number | string>[];
}
