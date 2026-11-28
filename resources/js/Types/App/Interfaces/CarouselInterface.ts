import type { ScreenSizeEnum } from '@/Types/App/Enums/ScreenSizeEnum';
import type { ComputedRef, Ref, ShallowRef } from 'vue';

export interface CarouselInterface {
    sliderTrack: Readonly<ShallowRef<HTMLElement | null>>;
    currentIndex: Ref<number>;
    translateX: Ref<number>;
    screenSize: Ref<ScreenSizeEnum>;
    visibleCards: ComputedRef<number>;
    maxIndex: ComputedRef<number>;
    canGoBack: ComputedRef<boolean>;
    canGoForward: ComputedRef<boolean>;
    nextSlide: () => void;
    previousSlide: () => void;
    setCurrentSlide: (slide: number) => void;
    updateTranslateX: () => void;
}
