<template>
    <section class="bg-black py-10 text-white md:py-10" id="properties">
        <div class="container mx-auto px-4">
            <div v-if="total === 0" class="py-16 text-center">
                <p class="text-purple-500">No results found.</p>
            </div>

            <template v-else>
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
                                v-for="property in allProperties"
                                :key="property.uuid"
                                class="flex-shrink-0 pr-4 md:pr-6"
                                :class="{
                                    'w-full':
                                        screenSize === ScreenSizeEnum.Mobile,
                                    'w-1/2':
                                        screenSize === ScreenSizeEnum.Tablet,
                                    'w-1/3':
                                        screenSize === ScreenSizeEnum.Desktop,
                                }"
                                ref="slideItems"
                            >
                                <PropertyCard :card="property" />
                            </div>
                        </div>
                    </Transition>
                </div>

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
import { IndexPropertyInterface } from '@/Types/App/Interfaces/IndexPropertyInterface';
import { IndexPropertyPaginatedInterface } from '@/Types/App/Interfaces/IndexPropertyPaginatedInterface';
import { router } from '@inertiajs/vue3';
import {
    computed,
    ComputedRef,
    nextTick,
    onMounted,
    ref,
    Ref,
    watch,
} from 'vue';

const {
    properties,
    filterPage,
}: { properties: IndexPropertyPaginatedInterface; filterPage: number | null } =
    defineProps<{
        properties: IndexPropertyPaginatedInterface;
        filterPage: number | null;
    }>();

const allProperties: Ref<IndexPropertyInterface[]> = ref<
    IndexPropertyInterface[]
>([...properties.data]);
const page: Ref<number> = ref<number>(properties.currentPage);
const total: Ref<number> = ref<number>(properties.total);
const isLoadingNext: Ref<boolean> = ref<boolean>(false);
const loadedPages: Ref<Set<number>> = ref<Set<number>>(
    new Set([properties.currentPage]),
);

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
    updateTranslateX,
}: CarouselInterface = useCarousel({
    itemCount: (): number => total.value,
    cardsPerScreen: {
        [ScreenSizeEnum.Mobile]: 1,
        [ScreenSizeEnum.Tablet]: 2,
        [ScreenSizeEnum.Desktop]: 3,
    },
    onForward: (): void => maybeLoadNextPage(),
});

const currentVisibleEnd: ComputedRef<number> = computed(
    (): number => currentIndex.value + visibleCards.value,
);

const currentSlides: ComputedRef<string> = computed((): string =>
    Math.min(currentVisibleEnd.value, total.value).toString().padStart(2, '0'),
);

const slidesTotal: ComputedRef<string> = computed((): string =>
    total.value.toString().padStart(2, '0'),
);

const mustLoadNextPage = (): boolean => {
    const threshold: number = Math.floor(properties.perPage / 2);

    return (
        page.value * threshold >= currentVisibleEnd.value &&
        currentVisibleEnd.value % threshold === 0
    );
};

const resetPage = (): void => {
    router.get(
        HomeController.url(),
        {},
        {
            preserveScroll: true,
            replace: true,
        },
    );
};

const getNextPage = (page: number): void => {
    const query = { page: page } as const;

    router.get(
        HomeController.url({ query }),
        {},
        {
            preserveState: true,
            preserveScroll: true,
            only: ['properties'],
            replace: true,
            onStart: (): void => {
                isLoadingNext.value = true;
            },
            onFinish: (): void => {
                isLoadingNext.value = false;
            },
        },
    );
};

const maybeLoadNextPage = (): void => {
    if (isLoadingNext.value) {
        return;
    }

    if (mustLoadNextPage()) {
        const next: number = page.value + 1;

        if (loadedPages.value.has(next)) {
            return;
        }

        if (allProperties.value.length >= total.value) {
            return;
        }

        getNextPage(next);
    }
};

const resetStateFromProps = (
    newProps: IndexPropertyPaginatedInterface,
): void => {
    allProperties.value = [...newProps.data];
    page.value = newProps.currentPage;
    total.value = newProps.total;
    loadedPages.value = new Set([1]);
    currentIndex.value = 0;

    nextTick((): void => updateTranslateX());
};

watch(
    () => properties,
    (newProps: IndexPropertyPaginatedInterface): void => {
        if (!newProps) {
            return;
        }
        if (newProps.currentPage === 1) {
            resetStateFromProps(newProps);
            return;
        }

        if (newProps.currentPage > page.value) {
            const existing: Set<string> = new Set(
                allProperties.value.map(
                    (property: IndexPropertyInterface): string => property.uuid,
                ),
            );

            const toAppend: IndexPropertyInterface[] = newProps.data.filter(
                (property: IndexPropertyInterface): boolean =>
                    !existing.has(property.uuid),
            );

            if (toAppend.length > 0) {
                allProperties.value.push(...toAppend);
            }

            page.value = newProps.currentPage;
            total.value = newProps.total;
            loadedPages.value.add(newProps.currentPage);

            nextTick((): void => {
                updateTranslateX();
            });
        }
    },
    { deep: false },
);

watch(
    (): number | null => filterPage,
    (): void => {
        if (properties) {
            resetStateFromProps(properties);
        }
    },
    { deep: true },
);

onMounted((): void => {
    if (page.value !== 1) {
        resetPage();
    }
});
</script>
