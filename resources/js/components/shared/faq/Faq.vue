<script setup lang="ts">
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import ChevronIcon from '@/components/icons/ChevronIcon.vue';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import FaqCard from '@/components/shared/faq/FaqCard.vue';
import { useCarousel } from '@/composables/useCarousel';
import { content, t } from '@/lib/translations';
import { ChevronDirectionEnum } from '@/types/app/enums/ChevronDirectionEnum';
import type { CarouselInterface } from '@/types/app/interfaces/CarouselInterface';
import type { FaqInterface } from '@/types/app/interfaces/FaqInterface';

const faq: ComputedRef<FaqInterface[]> = computed((): FaqInterface[] =>
    Object.entries(content('faq')).map(
        ([key, question]: [
            string,
            Omit<FaqInterface, 'key'>,
        ]): FaqInterface => ({
            ...question,
            key,
        }),
    ),
);

const {
    translateX,
    canGoBack,
    canGoForward,
    nextSlide,
    previousSlide,
}: CarouselInterface = useCarousel({
    itemCount: (): number => faq.value.length,
    desktopVisibleCards: 3,
});
</script>

<template>
    <section class="bg-canvas py-8 pb-2 text-ink md:py-8 md:pb-2" id="faq">
        <div class="container mx-auto px-4">
            <div
                class="mb-8 flex flex-col items-start justify-between md:mb-12 md:flex-row md:items-center"
            >
                <div class="max-w-4xl">
                    <ThreeStars />
                    <h1 class="mb-4 text-2xl font-bold text-ink md:text-3xl">
                        {{ t('home.faq.title') }}
                    </h1>
                    <p class="text-sm text-shade-400">
                        {{ t('home.faq.description') }}
                    </p>
                </div>
            </div>

            <div class="mb-8 overflow-hidden">
                <div
                    ref="sliderTrack"
                    class="flex transition-transform duration-500 ease-in-out"
                    :style="{ transform: `translateX(-${translateX}px)` }"
                >
                    <div
                        v-for="card in faq"
                        :key="card.key"
                        class="w-full shrink-0 pr-4 md:w-1/2 md:pr-6 lg:w-1/3 3xl:w-1/4 4xl:w-1/5"
                        ref="slideItems"
                    >
                        <FaqCard :card="card" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <div class="flex gap-2">
                    <button
                        class="border border-shade-800 p-1.5 transition-colors duration-300 md:p-2"
                        :class="{
                            'hover:bg-shade-800': canGoBack,
                            'cursor-not-allowed opacity-50': !canGoBack,
                        }"
                        @click="previousSlide"
                        :disabled="!canGoBack"
                        :aria-label="t('shared.carousel.previous')"
                    >
                        <ChevronIcon :direction="ChevronDirectionEnum.Left" />
                    </button>
                    <button
                        class="border border-shade-800 p-1.5 transition-colors duration-300 md:p-2"
                        :class="{
                            'hover:bg-shade-800': canGoForward,
                            'cursor-not-allowed opacity-50': !canGoForward,
                        }"
                        @click="nextSlide"
                        :disabled="!canGoForward"
                        :aria-label="t('shared.carousel.next')"
                    >
                        <ChevronIcon :direction="ChevronDirectionEnum.Right" />
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
