<template>
    <section class="bg-black py-8 pb-2 text-white md:py-8 md:pb-2" id="faq">
        <div class="container mx-auto px-4">
            <div
                class="mb-8 flex flex-col items-start justify-between md:mb-12 md:flex-row md:items-center"
            >
                <div class="max-w-4xl">
                    <ThreeStars />
                    <h1 class="mb-4 text-2xl font-bold text-white md:text-3xl">
                        Frequently Asked Questions
                    </h1>
                    <p class="text-sm text-gray-400">
                        Find answers to common questions about Real estate's
                        services, property listings, and the real estate
                        process. We're here to provide clarity and assist you
                        every step of the way.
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
                        :key="card.uuid"
                        class="flex-shrink-0 pr-4 md:pr-6"
                        :class="{
                            'w-full': screenSize === ScreenSizeEnum.Mobile,
                            'w-1/2': screenSize === ScreenSizeEnum.Tablet,
                            'w-1/3': screenSize === ScreenSizeEnum.Desktop,
                        }"
                        ref="slideItems"
                    >
                        <FaqCard :card="card" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <div class="flex gap-2">
                    <button
                        class="border border-gray-800 p-1.5 transition-colors duration-300 md:p-2"
                        :class="{
                            'hover:bg-gray-800': canGoBack,
                            'cursor-not-allowed opacity-50': !canGoBack,
                        }"
                        @click="previousSlide"
                        :disabled="!canGoBack"
                        aria-label="Previous slide"
                    >
                        <ChevronIcon :direction="ChevronDirectionEnum.Left" />
                    </button>
                    <button
                        class="border border-gray-800 p-1.5 transition-colors duration-300 md:p-2"
                        :class="{
                            'hover:bg-gray-800': canGoForward,
                            'cursor-not-allowed opacity-50': !canGoForward,
                        }"
                        @click="nextSlide"
                        :disabled="!canGoForward"
                        aria-label="Next slide"
                    >
                        <ChevronIcon :direction="ChevronDirectionEnum.Right" />
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
<script setup lang="ts">
import ThreeStars from '@/Components/Icons/ThreeStarsIcon.vue';
import { useCarousel } from '@/Composables/useCarousel';
import { CarouselInterface } from '@/Types/App/Interfaces/CarouselInterface';

import ChevronIcon from '@/Components/Icons/ChevronIcon.vue';
import FaqCard from '@/Components/Shared/Faq/FaqCard.vue';
import { ChevronDirectionEnum } from '@/Types/App/Enums/ChevronDirectionEnum';
import { ScreenSizeEnum } from '@/Types/App/Enums/ScreenSizeEnum';
import { FaqInterface } from '@/Types/App/Interfaces/FaqInterface';

const { faq }: { faq: FaqInterface[] } = defineProps<{
    faq: FaqInterface[];
}>();

const {
    sliderTrack,
    slideItems,
    translateX,
    screenSize,
    canGoBack,
    canGoForward,
    nextSlide,
    previousSlide,
}: CarouselInterface = useCarousel({
    itemCount: (): number => faq.length,
    cardsPerScreen: {
        [ScreenSizeEnum.Mobile]: 1,
        [ScreenSizeEnum.Tablet]: 2,
        [ScreenSizeEnum.Desktop]: 3,
    },
});
</script>
