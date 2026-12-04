<script setup lang="ts">
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import ClientTestimonialCard from '@/components/home/client-testimonials/ClientTestimonialCard.vue';
import ChevronIcon from '@/components/icons/ChevronIcon.vue';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { useCarousel } from '@/composables/useCarousel';
import { camel } from '@/lib/camelCase';
import { content, t } from '@/lib/translations';
import { ChevronDirectionEnum } from '@/types/app/enums/ChevronDirectionEnum';
import type { CarouselInterface } from '@/types/app/interfaces/CarouselInterface';
import type { TestimonialInterface } from '@/types/app/interfaces/TestimonialInterface';

const { photos }: { photos: Record<string, string> } = defineProps<{
    photos: Record<string, string>;
}>();

const testimonials: ComputedRef<TestimonialInterface[]> = computed(
    (): TestimonialInterface[] =>
        Object.entries(content('testimonials')).map(
            ([key, testimonial]): TestimonialInterface => ({
                ...testimonial,
                key,
                thumbnail: photos[camel(key)] ?? '',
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
    itemCount: (): number => testimonials.value.length,
    desktopVisibleCards: 3,
});
</script>

<template>
    <section
        class="bg-canvas py-8 pb-4 text-ink md:py-8 md:pb-4"
        id="testimonials"
    >
        <div class="container mx-auto px-4">
            <div
                class="mb-8 flex flex-col gap-6 md:mb-12 md:flex-row md:items-start md:justify-between"
            >
                <div class="max-w-2xl">
                    <ThreeStars />
                    <div class="mb-4 flex items-center gap-2">
                        <h2 class="text-2xl font-bold md:text-3xl">
                            {{ t('home.testimonials.title') }}
                        </h2>
                    </div>

                    <p
                        class="text-sm whitespace-normal text-shade-400 md:text-base lg:whitespace-nowrap"
                    >
                        {{ t('home.testimonials.description') }}
                    </p>
                </div>
            </div>

            <div class="mb-8 overflow-hidden">
                <div
                    ref="sliderTrack"
                    class="flex transition-transform duration-500 ease-in-out"
                    :style="{
                        transform: `translateX(-${translateX}px)`,
                    }"
                >
                    <div
                        v-for="testimonial in testimonials"
                        :key="testimonial.key"
                        class="w-full shrink-0 pr-4 md:w-1/2 md:pr-6 lg:w-1/3 3xl:w-1/4 4xl:w-1/5"
                        ref="slideItems"
                    >
                        <ClientTestimonialCard :card="testimonial" />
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
