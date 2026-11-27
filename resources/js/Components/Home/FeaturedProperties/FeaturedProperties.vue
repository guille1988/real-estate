<template>
    <section class="bg-black py-10 text-white md:py-10" id="properties">
        <div class="container mx-auto px-4">
            <div v-if="properties.total === 0" class="py-16 text-center">
                <p class="text-purple-500">No results found.</p>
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
                        <Transition
                            appear
                            enter-active-class="transition-opacity duration-200 ease-out"
                            enter-from-class="opacity-0"
                            enter-to-class="opacity-100"
                            leave-active-class="transition-opacity duration-200 ease-in"
                            leave-from-class="opacity-100"
                            leave-to-class="opacity-0"
                        >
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
                                    class="flex-shrink-0 pr-4 md:pr-6"
                                    :class="{
                                        'w-full':
                                            screenSize ===
                                            ScreenSizeEnum.Mobile,
                                        'w-1/2':
                                            screenSize ===
                                            ScreenSizeEnum.Tablet,
                                        'w-1/3':
                                            screenSize ===
                                            ScreenSizeEnum.Desktop,
                                    }"
                                    ref="slideItems"
                                >
                                    <PropertyCard :card="property" />
                                </div>
                            </div>
                        </Transition>
                    </div>
                </InfiniteScroll>

                <div class="flex items-center justify-between">
                    <p class="text-xs text-gray-400 md:text-sm">
                        {{ `${currentSlides} of ${slidesTotal}` }}
                    </p>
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
                            <ChevronIcon
                                :direction="ChevronDirectionEnum.Left"
                            />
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

<script setup lang="ts">
import ChevronIcon from '@/Components/Icons/ChevronIcon.vue';
import PropertyCard from '@/Components/Shared/Properties/PropertyCard.vue';
import { useCarousel } from '@/Composables/useCarousel';
import HomeController from '@/Routes/actions/App/Http/Controllers/HomeController';
import { ChevronDirectionEnum } from '@/Types/App/Enums/ChevronDirectionEnum';
import { ScreenSizeEnum } from '@/Types/App/Enums/ScreenSizeEnum';
import { CarouselInterface } from '@/Types/App/Interfaces/CarouselInterface';
import { IndexPropertyPaginatedInterface } from '@/Types/App/Interfaces/IndexPropertyPaginatedInterface';
import type { InfiniteScrollRef } from '@inertiajs/core';
import { InfiniteScroll, router, usePage } from '@inertiajs/vue3';
import { computed, ComputedRef, onMounted, ref, Ref } from 'vue';

const { properties }: { properties: IndexPropertyPaginatedInterface } =
    defineProps<{
        properties: IndexPropertyPaginatedInterface;
    }>();

const infiniteScroll: Ref<InfiniteScrollRef | null> =
    ref<InfiniteScrollRef | null>(null);

const {
    sliderTrack,
    slideItems,
    currentIndex,
    translateX,
    screenSize,
    visibleCards,
    canGoBack,
    canGoForward,
    nextSlide,
    previousSlide,
}: CarouselInterface = useCarousel({
    itemCount: (): number => properties.total,
    cardsPerScreen: {
        [ScreenSizeEnum.Mobile]: 1,
        [ScreenSizeEnum.Tablet]: 2,
        [ScreenSizeEnum.Desktop]: 3,
    },
    onForward: (): void => loadNextPageNearTheEnd(),
});

/*
 * InfiniteScroll tags the cards of the track with the page they came from.
 */
const sliderTrackElement = (): HTMLElement | null => sliderTrack.value;

const currentVisibleEnd: ComputedRef<number> = computed(
    (): number => currentIndex.value + visibleCards.value,
);

const currentSlides: ComputedRef<string> = computed((): string =>
    Math.min(currentVisibleEnd.value, properties.total)
        .toString()
        .padStart(2, '0'),
);

const slidesTotal: ComputedRef<string> = computed((): string =>
    properties.total.toString().padStart(2, '0'),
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
