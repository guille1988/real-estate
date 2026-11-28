import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

export type EmitSearchFilterEventsType = {
    optionSelected: [
        cardId: number,
        option: OptionInterface<number[] | string | boolean> | null,
    ];
};
