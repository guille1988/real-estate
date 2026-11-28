import type { ScreenSizeEnum } from '@/Types/App/Enums/ScreenSizeEnum';

export interface CarouselOptionsInterface {
    itemCount: () => number;
    cardsPerScreen: Record<ScreenSizeEnum, number>;
    onForward?: () => void;
}
