import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

export interface DropdownInputInterface {
    id: string;
    label: string;
    modelValue: string | number | null;
    placeholder: string;
    options: OptionInterface<number | string>[];
}
