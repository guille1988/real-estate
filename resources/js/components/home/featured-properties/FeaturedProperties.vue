<script setup lang="ts">
import type { InfiniteScrollRef } from '@inertiajs/core';
import { InfiniteScroll, router, usePage } from '@inertiajs/vue3';
import type { ComputedRef, Ref } from 'vue';
import { computed, onMounted, ref } from 'vue';

import HomeController from '@/actions/App/Http/Controllers/HomeController';
import ChevronIcon from '@/components/icons/ChevronIcon.vue';
import CarouselCounter from '@/components/shared/carousels/CarouselCounter.vue';
import PropertyCard from '@/components/shared/properties/PropertyCard.vue';
import { useCarousel } from '@/composables/useCarousel';
import { t } from '@/lib/translations';
import { ChevronDirectionEnum } from '@/types/app/enums/ChevronDirectionEnum';
import type { CarouselInterface } from '@/types/app/interfaces/CarouselInterface';
import type { IndexPropertyPaginatedInterface } from '@/types/app/interfaces/IndexPropertyPaginatedInterface';

const { properties }: { properties: IndexPropertyPaginatedInterface } =
    defineProps<{
        properties: IndexPropertyPaginatedInterface;
    }>();

const infiniteScroll: Ref<InfiniteScrollRef | null> =
    ref<InfiniteScrollRef | null>(null);

const {
    sliderTrack,
    currentIndex,
    translateX,
    visibleCards,
    canGoBack,
    canGoForward,
    nextSlide,
    previousSlide,
}: CarouselInterface = useCarousel({
    itemCount: (): number => properties.total,
    desktopVisibleCards: 3,
    onForward: (): void => loadNextPageNearTheEnd(),
});

// InfiniteScroll tags the cards of the track with the page they came from.
const sliderTrackElement = (): HTMLElement | null => sliderTrack.value;

const currentVisibleEnd: ComputedRef<number> = computed(
    (): number => currentIndex.value + visibleCards.value,
);

/*
 * The next page is asked for while half a page of loaded cards is still
 * ahead, so the cards are there before the carousel reaches them.
 */
const loadNextPageNearTheEnd = (): void => {
    const cardsAhead: number = properties.data.length - currentVisibleEnd.value;

    if (cardsAhead <= properties.perPage / 2) {
        infiniteScroll.value?.fetchNext();
    }
};

/*
 * The carousel always starts at the first page: an address that still
 * carries a page, from a link or a bookmark, is taken back to it.
 */
onMounted((): void => {
    if (
        new URL(usePage().url, window.location.origin).searchParams.has('page')
    ) {
        router.get(
            HomeController.url(),
            {},
            {
                preserveScroll: true,
                replace: true,
            },
        );
    }
});
</script>

<template>
    <section class="bg-canvas py-10 text-ink md:py-10" id="featured-properties">
        <div class="container mx-auto px-4">
            <div v-if="properties.total === 0" class="py-16 text-center">
                <p class="text-purple-600 dark:text-purple-500">
                    {{ t('home.properties.empty') }}
                </p>
            </div>

            <template v-else>
                <InfiniteScroll
                    ref="infiniteScroll"
                    data="properties"
                    :items-element="sliderTrackElement"
                    manual
                    only-next
                    preserve-url
                >
                    <div class="mb-8 overflow-hidden">
                        <div
                            ref="sliderTrack"
                            class="flex transition-transform duration-500 ease-in-out"
                            :style="{
                                transform: `translateX(-${translateX}px)`,
                            }"
                        >
                            <div
                                v-for="property in properties.data"
                                :key="property.uuid"
                                class="w-full shrink-0 pr-4 md:w-1/2 md:pr-6 lg:w-1/3 3xl:w-1/4 4xl:w-1/5"
                                ref="slideItems"
                            >
                                <PropertyCard :card="property" />
                            </div>
                        </div>
                    </div>
                </InfiniteScroll>

                <div class="flex items-center justify-between">
                    <CarouselCounter
                        :current-index="currentIndex"
                        :total="properties.total"
                    />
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
                            <ChevronIcon
                                :direction="ChevronDirectionEnum.Left"
                            />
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
                            <ChevronIcon
                                :direction="ChevronDirectionEnum.Right"
                            />
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </section>
</template>
