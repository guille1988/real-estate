<script setup lang="ts">
import type { ComputedRef, Ref } from 'vue';
import { computed, nextTick, ref, watch } from 'vue';

import OfficeLocationCard from '@/components/contact/office-locations/OfficeLocationCard.vue';
import ChevronIcon from '@/components/icons/ChevronIcon.vue';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import { useCarousel } from '@/composables/useCarousel';
import { ChevronDirectionEnum } from '@/types/app/enums/ChevronDirectionEnum';
import { OfficeLocationTypeEnum } from '@/types/app/enums/OfficeLocationTypeEnum';
import type { CarouselInterface } from '@/types/app/interfaces/CarouselInterface';
import type { OfficeLocationInterface } from '@/types/app/interfaces/OfficeLocationInterface';

const { officeLocations }: { officeLocations: OfficeLocationInterface[] } =
    defineProps<{
        officeLocations: OfficeLocationInterface[];
    }>();

const activeTab: Ref<string> = ref<OfficeLocationTypeEnum>(
    OfficeLocationTypeEnum.All,
);

const activeTabEqualsTo = (tab: OfficeLocationTypeEnum): boolean =>
    activeTab.value === tab;

const setActiveTab = (tab: OfficeLocationTypeEnum): void => {
    activeTab.value = tab;
};

const filteredCards: ComputedRef<OfficeLocationInterface[]> = computed(
    (): OfficeLocationInterface[] =>
        activeTabEqualsTo(OfficeLocationTypeEnum.All)
            ? officeLocations
            : officeLocations.filter(
                  (officeLocation: OfficeLocationInterface): boolean =>
                      activeTabEqualsTo(officeLocation.type),
              ),
);

const {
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
}: CarouselInterface = useCarousel({
    itemCount: (): number => filteredCards.value.length,
    desktopVisibleCards: 2,
});

const totalSlidesAreGreaterThan = (slide: number): boolean =>
    maxIndex.value >= slide;

const filteredCardsAreGreaterThan = (quantity: number): boolean =>
    filteredCards.value.length > quantity;

const shouldShowArrows: ComputedRef<boolean> = computed((): boolean =>
    filteredCardsAreGreaterThan(visibleCards.value),
);

watch(activeTab, (): void => {
    currentIndex.value = 0;
    nextTick(() => {
        updateTranslateX();
    });
});

watch(filteredCards, (): void => {
    currentIndex.value = Math.min(currentIndex.value, maxIndex.value);
    nextTick((): void => {
        updateTranslateX();
    });
});
</script>

<template>
    <section class="w-full bg-black py-8 text-white" id="office-locations">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12">
                <ThreeStars />
                <h2 class="mb-4 text-3xl font-medium">
                    Discover Our Office Locations
                </h2>
                <p class="w-full text-gray-400">
                    Real estate is here to serve you across multiple locations.
                    Whether you're looking to meet our team, discuss real estate
                    opportunities, or simply drop by for a chat, we have offices
                    conveniently located to serve your needs. Explore the
                    categories below to find the Real estate office nearest to
                    you.
                </p>
            </div>

            <div class="mb-10">
                <div class="inline-flex rounded-md bg-neutral-900/50 p-1">
                    <button
                        @click="setActiveTab(OfficeLocationTypeEnum.All)"
                        :class="[
                            'rounded-md px-6 py-2 text-sm transition-colors duration-200',
                            activeTabEqualsTo(OfficeLocationTypeEnum.All)
                                ? 'bg-neutral-800 outline outline-1 outline-black'
                                : 'text-gray-400 hover:text-white',
                        ]"
                    >
                        All
                    </button>
                    <button
                        @click="setActiveTab(OfficeLocationTypeEnum.Regional)"
                        :class="[
                            'rounded-md px-6 py-2 text-sm transition-colors duration-200',
                            activeTabEqualsTo(OfficeLocationTypeEnum.Regional)
                                ? 'bg-neutral-800 outline outline-1 outline-black'
                                : 'text-gray-400 hover:text-white',
                        ]"
                    >
                        Regional
                    </button>
                    <button
                        @click="
                            setActiveTab(OfficeLocationTypeEnum.International)
                        "
                        :class="[
                            'rounded-md px-6 py-2 text-sm transition-colors duration-200',
                            activeTabEqualsTo(
                                OfficeLocationTypeEnum.International,
                            )
                                ? 'bg-neutral-800 outline outline-1 outline-black'
                                : 'text-gray-400 hover:text-white',
                        ]"
                    >
                        International
                    </button>
                </div>
            </div>

            <div class="relative">
                <div class="overflow-hidden">
                    <div
                        ref="sliderTrack"
                        class="flex transition-transform duration-300 ease-in-out"
                        :style="{
                            transform: `translateX(-${translateX}px)`,
                        }"
                    >
                        <div
                            v-for="card in filteredCards"
                            :key="card.uuid"
                            class="w-full shrink-0 pr-6 md:w-1/2 3xl:w-1/3 4xl:w-1/4"
                            ref="slideItems"
                        >
                            <OfficeLocationCard :card="card" />
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end" v-if="shouldShowArrows">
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

                <div
                    v-if="totalSlidesAreGreaterThan(1)"
                    class="mt-6 flex justify-center gap-2"
                >
                    <button
                        v-for="index in maxIndex + 1"
                        :key="index - 1"
                        @click="setCurrentSlide(index - 1)"
                        :class="[
                            'h-2 w-2 rounded-full transition-all',
                            currentIndex === index - 1
                                ? 'w-4 bg-purple-600'
                                : 'bg-neutral-700 hover:bg-neutral-500',
                        ]"
                        :aria-label="`Go to slide ${index}`"
                    ></button>
                </div>
            </div>
        </div>
    </section>
</template>
