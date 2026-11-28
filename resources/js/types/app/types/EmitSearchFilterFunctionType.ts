import type { EmitSearchFilterEventsType } from './EmitSearchFilterEventsType';

export interface EmitSearchFilterFunctionType {
    <T extends keyof EmitSearchFilterEventsType>(
        event: T,
        ...args: EmitSearchFilterEventsType[T]
    ): void;
}
