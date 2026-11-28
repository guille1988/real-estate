import type { ComputedRef, Ref, ShallowRef } from 'vue';
import { computed, onMounted, onUnmounted, ref, useTemplateRef } from 'vue';

import type { CarouselInterface } from '@/types/app/interfaces/CarouselInterface';
import type { CarouselOptionsInterface } from '@/types/app/interfaces/CarouselOptionsInterface';

/*
 * A row of cards that moves one card at a time. The width classes of the cards
 * decide how many fit on each screen; the carousel only measures them, so the
 * page the server renders already has the right widths.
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
    const resizeTimeout: Ref<number | null> = ref<number | null>(null);

    const visibleCards: Ref<number> = ref<number>(options.desktopVisibleCards);

    const maxIndex: ComputedRef<number> = computed((): number =>
        Math.max(0, options.itemCount() - visibleCards.value),
    );

    const canGoBack: ComputedRef<boolean> = computed(
        (): boolean => currentIndex.value > 0,
    );

    const canGoForward: ComputedRef<boolean> = computed(
        (): boolean => currentIndex.value < maxIndex.value,
    );

    const cardWidth = (): number =>
        slideItems.value?.at(0)?.getBoundingClientRect().width ?? 0;

    const updateTranslateX = (): void => {
        translateX.value = cardWidth() * currentIndex.value;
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

    const measure = (): void => {
        const trackWidth: number =
            sliderTrack.value?.getBoundingClientRect().width ?? 0;
        const width: number = cardWidth();

        visibleCards.value =
            width === 0
                ? options.desktopVisibleCards
                : Math.max(1, Math.round(trackWidth / width));
        currentIndex.value = Math.min(currentIndex.value, maxIndex.value);

        updateTranslateX();
    };

    const handleResize = (): void => {
        if (resizeTimeout.value !== null) {
            window.clearTimeout(resizeTimeout.value);
        }

        resizeTimeout.value = window.setTimeout((): void => {
            measure();
        }, 200);
    };

    onMounted((): void => {
        measure();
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
