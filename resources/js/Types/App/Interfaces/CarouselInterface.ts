import { ScreenSizeEnum } from '@/Types/App/Enums/ScreenSizeEnum';
import { ComputedRef, Ref } from 'vue';

export interface CarouselInterface {
    sliderTrack: Ref<HTMLElement | null>;
    slideItems: Ref<HTMLElement[]>;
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
