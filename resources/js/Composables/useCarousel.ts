import type { ComputedRef, Ref, ShallowRef } from 'vue';
import {
    computed,
    nextTick,
    onMounted,
    onUnmounted,
    ref,
    useTemplateRef,
    watch,
} from 'vue';

import { ScreenSizeEnum } from '@/Types/App/Enums/ScreenSizeEnum';
import type { CarouselInterface } from '@/Types/App/Interfaces/CarouselInterface';
import type { CarouselOptionsInterface } from '@/Types/App/Interfaces/CarouselOptionsInterface';
import type { ScreenSizeConfigInterface } from '@/Types/App/Interfaces/ScreenSizeConfigInterface';

/*
 * A row of cards that moves one card at a time. How many cards fit depends on
 * the width of the screen, so it is measured again when the window changes.
 */
export function useCarousel(
    options: CarouselOptionsInterface,
): CarouselInterface {
    /*
     * The template marks them with ref="sliderTrack" and ref="slideItems", so the
     * component that uses the carousel does not have to declare them itself.
     */
    const sliderTrack: Readonly<ShallowRef<HTMLElement | null>> =
        useTemplateRef<HTMLElement>('sliderTrack');
    const slideItems: Readonly<ShallowRef<HTMLElement[] | null>> =
        useTemplateRef<HTMLElement[]>('slideItems');
    const currentIndex: Ref<number> = ref<number>(0);
    const translateX: Ref<number> = ref<number>(0);
    const screenSize: Ref<ScreenSizeEnum> = ref<ScreenSizeEnum>(
        ScreenSizeEnum.Desktop,
    );
    const resizeTimeout: Ref<number | null> = ref<number | null>(null);

    const visibleCards: ComputedRef<number> = computed(
        (): number => options.cardsPerScreen[screenSize.value],
    );

    const maxIndex: ComputedRef<number> = computed((): number =>
        Math.max(0, options.itemCount() - visibleCards.value),
    );

    const canGoBack: ComputedRef<boolean> = computed(
        (): boolean => currentIndex.value > 0,
    );

    const canGoForward: ComputedRef<boolean> = computed(
        (): boolean => currentIndex.value < maxIndex.value,
    );

    const updateTranslateX = (): void => {
        if (!sliderTrack.value || (slideItems.value?.length ?? 0) === 0) return;

        if (currentIndex.value === 0) {
            translateX.value = 0;
            return;
        }

        const containerWidth: number =
            sliderTrack.value.parentElement?.clientWidth ?? 0;
        const cardWidth: number = containerWidth / visibleCards.value;

        translateX.value = cardWidth * currentIndex.value;
    };

    const setCurrentSlide = (slide: number): void => {
        currentIndex.value = Math.min(Math.max(0, slide), maxIndex.value);
        updateTranslateX();
    };

    const nextSlide = (): void => {
        if (!canGoForward.value) return;
        currentIndex.value = Math.min(currentIndex.value + 1, maxIndex.value);
        options.onForward?.();
        updateTranslateX();
    };

    const previousSlide = (): void => {
        if (!canGoBack.value) return;
        currentIndex.value = Math.max(currentIndex.value - 1, 0);
        updateTranslateX();
    };

    const updateScreenSize = (): void => {
        const screenSizes: ScreenSizeConfigInterface[] = [
            { max: 768, type: ScreenSizeEnum.Mobile },
            { max: 1024, type: ScreenSizeEnum.Tablet },
        ];

        const width: number = window.innerWidth;
        const match: ScreenSizeConfigInterface | undefined = screenSizes.find(
            (screenSizeConfig: ScreenSizeConfigInterface) =>
                width < screenSizeConfig.max,
        );

        screenSize.value =
            match === undefined ? ScreenSizeEnum.Desktop : match.type;

        currentIndex.value = Math.min(currentIndex.value, maxIndex.value);

        void nextTick((): void => {
            updateTranslateX();
        });
    };

    const handleResize = (): void => {
        if (resizeTimeout.value !== null) {
            window.clearTimeout(resizeTimeout.value);
        }

        resizeTimeout.value = window.setTimeout((): void => {
            updateScreenSize();
        }, 200);
    };

    watch(screenSize, (): void => {
        updateTranslateX();
    });

    onMounted((): void => {
        updateScreenSize();
        window.addEventListener('resize', handleResize);
    });

    onUnmounted((): void => {
        if (resizeTimeout.value !== null) {
            window.clearTimeout(resizeTimeout.value);
        }

        window.removeEventListener('resize', handleResize);
    });

    return {
        sliderTrack,
        currentIndex,
        translateX,
        screenSize,
        visibleCards,
        maxIndex,
        canGoBack,
        canGoForward,
        nextSlide,
        previousSlide,
        setCurrentSlide,
        updateTranslateX,
    };
}
