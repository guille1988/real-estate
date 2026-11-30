import type { TurnstileOptionsInterface } from '@/types/app/interfaces/TurnstileOptionsInterface';

export interface TurnstileInterface {
    render: (
        container: HTMLElement,
        options: TurnstileOptionsInterface,
    ) => string;
    reset: (widgetId: string) => void;
    remove: (widgetId: string) => void;
}
