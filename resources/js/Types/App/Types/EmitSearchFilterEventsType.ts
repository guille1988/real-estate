import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

export interface EmitSearchFilterEventsType {
    optionSelected: [
        cardId: number,
        option: OptionInterface<number[] | string | boolean> | null,
    ];
}
