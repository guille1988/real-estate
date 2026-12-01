<script setup lang="ts">
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import ClientCard from '@/components/about/clients/ClientCard.vue';
import ChevronIcon from '@/components/icons/ChevronIcon.vue';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { useCarousel } from '@/composables/useCarousel';
import { content, t } from '@/lib/translations';
import { ChevronDirectionEnum } from '@/types/app/enums/ChevronDirectionEnum';
import type { CarouselInterface } from '@/types/app/interfaces/CarouselInterface';
import type { ClientInterface } from '@/types/app/interfaces/ClientInterface';

const clients: ComputedRef<ClientInterface[]> = computed(
    (): ClientInterface[] =>
        Object.entries(content('clients')).map(
            ([key, client]: [
                string,
                Omit<ClientInterface, 'key'>,
            ]): ClientInterface => ({ ...client, key }),
        ),
);

const {
    translateX,
    canGoBack,
    canGoForward,
    nextSlide,
    previousSlide,
}: CarouselInterface = useCarousel({
    itemCount: (): number => clients.value.length,
    desktopVisibleCards: 2,
});
</script>

<template>
    <section
        class="w-full max-w-full overflow-x-hidden bg-canvas py-8 text-ink"
        id="clients"
    >
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl md:mb-16">
                <ThreeStars />
                <h2 class="mb-6 text-2xl font-bold md:text-3xl">
                    {{ t('about.clients.title') }}
                </h2>
                <p class="leading-relaxed text-shade-400">
                    {{ t('about.clients.description') }}
                </p>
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
                        v-for="card in clients"
                        :key="card.key"
                        class="w-full shrink-0 pr-6 md:w-1/2 3xl:w-1/3 4xl:w-1/4"
                        ref="slideItems"
                    >
                        <ClientCard :card="card" />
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
                        :aria-label="t('layout.carousel.previous')"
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
                        :aria-label="t('layout.carousel.next')"
                    >
                        <ChevronIcon :direction="ChevronDirectionEnum.Right" />
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
