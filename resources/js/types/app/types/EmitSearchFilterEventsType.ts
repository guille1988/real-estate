import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

export interface EmitSearchFilterEventsType {
    optionSelected: [
        cardId: number,
        option: OptionInterface<number[] | string | boolean> | null,
    ];
}
