<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import type { ComputedRef, Ref } from 'vue';
import { computed, ref } from 'vue';
import { toast } from 'vue3-toastify';

import { index } from '@/actions/App/Http/Controllers/PropertyController';
import SearchIcon from '@/components/icons/SearchIcon.vue';
import TrashIcon from '@/components/icons/TrashIcon.vue';
import Properties from '@/components/properties/search/properties/Properties.vue';
import SearchFilterCard from '@/components/properties/search/SearchFilterCard.vue';
import { t } from '@/lib/translations';
import type { PropertyAreaRangeEnum } from '@/types/app/enums/PropertyAreaRangeEnum';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyPriceRangeEnum } from '@/types/app/enums/PropertyPriceRangeEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { FilterInterface } from '@/types/app/interfaces/FilterInterface';
import type { IndexPropertyPaginatedInterface } from '@/types/app/interfaces/IndexPropertyPaginatedInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';
import type { SearchFilterCardInterface } from '@/types/app/interfaces/SearchFilterCardInterface';

const {
    areas,
    locations,
    prices,
    types,
    filters,
}: {
    areas: OptionInterface<PropertyAreaRangeEnum>[];
    locations: OptionInterface<PropertyLocationEnum>[];
    prices: OptionInterface<PropertyPriceRangeEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
    filters: FilterInterface;
} = defineProps<{
    properties: IndexPropertyPaginatedInterface;
    areas: OptionInterface<PropertyAreaRangeEnum>[];
    locations: OptionInterface<PropertyLocationEnum>[];
    prices: OptionInterface<PropertyPriceRangeEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
    filters: FilterInterface;
}>();

const filterCards: ComputedRef<SearchFilterCardInterface[]> = computed(
    (): SearchFilterCardInterface[] => [
        {
            id: 1,
            icon: 'LocalizationIcon',
            label: 'properties.filters.location',
            options: locations,
        },
        {
            id: 2,
            icon: 'HouseIcon',
            label: 'properties.filters.type',
            options: types,
        },
        {
            id: 3,
            icon: 'MoneyIcon',
            label: 'properties.filters.price',
            options: prices,
        },
        {
            id: 4,
            icon: 'ChartIcon',
            label: 'properties.filters.area',
            options: areas,
        },
        {
            id: 5,
            icon: 'ThunderIcon',
            label: 'properties.filters.featured',
            options: [
                { label: t('properties.filters.yes'), value: true },
                { label: t('properties.filters.no'), value: false },
            ],
        },
    ],
);

const page: Ref<number | undefined> = ref<number | undefined>(
    filters.page ?? undefined,
);

const search: Ref<string | undefined> = ref<string | undefined>(
    filters.search ?? undefined,
);
const location: Ref<string | undefined> = ref<string | undefined>(
    filters.location ?? undefined,
);
const type: Ref<string | undefined> = ref<string | undefined>(
    filters.type ?? undefined,
);

const price: Ref<string | undefined> = ref<string | undefined>(
    filters.price ?? undefined,
);

const area: Ref<string | undefined> = ref<string | undefined>(
    filters.area ?? undefined,
);

const isFeatured: Ref<boolean | undefined> = ref<boolean | undefined>(
    filters.isFeatured ?? undefined,
);

const isSearching: Ref<boolean> = ref<boolean>(false);
const selectedFilters = ref<
    Record<number, OptionInterface<number[] | string | boolean>>
>({});

const applyFilters = (fromClearingFilters: boolean = false): void => {
    if (isSearching.value) {
        return;
    }

    const query = {
        page: undefined,
        search: search.value?.trim(),
        location: location.value,
        type: type.value,
        price: price.value,
        area: area.value,
        isFeatured: isFeatured.value,
    } as const;

    router.get(
        index.url({ query }),
        {},
        {
            preserveState: true,
            preserveScroll: true,
            only: ['properties', 'filters'],
            reset: ['properties'],
            replace: true,
            onStart: (): void => {
                isSearching.value = true;
            },
            onFinish: (): void => {
                isSearching.value = false;
            },
            onSuccess: (): void => {
                const message: string = fromClearingFilters
                    ? t('properties.search.cleared')
                    : t('properties.search.applied');

                toast.success(message);
            },
        },
    );
};

const handleOptionSelected = (
    cardId: number,
    option: OptionInterface<number[] | string | boolean> | null,
): void => {
    const updateWith: Record<
        number,
        (option: OptionInterface<number[] | string | boolean> | null) => void
    > = {
        1: (option: OptionInterface<number[] | string | boolean> | null) => {
            location.value = option ? String(option.value) : undefined;
        },
        2: (option: OptionInterface<number[] | string | boolean> | null) => {
            type.value = option ? String(option.value) : undefined;
        },
        3: (option: OptionInterface<number[] | string | boolean> | null) => {
            price.value = option ? String(option.value) : undefined;
        },
        4: (option: OptionInterface<number[] | string | boolean> | null) => {
            area.value = option ? String(option.value) : undefined;
        },
        5: (option: OptionInterface<number[] | string | boolean> | null) => {
            isFeatured.value = option ? Boolean(option.value) : undefined;
        },
    };

    if (option === null) {
        delete selectedFilters.value[cardId];
    } else {
        selectedFilters.value[cardId] = option;
    }

    updateWith[cardId]?.(option);
};

const getSelectedValue = (
    card: SearchFilterCardInterface,
): string | boolean | null => {
    const valueById: Record<number, () => string | boolean | null> = {
        1: () => location.value ?? null,
        2: () => type.value ?? null,
        3: () => price.value ?? null,
        4: () => area.value ?? null,
        5: () => isFeatured.value ?? null,
    };

    return valueById[card.id]?.() ?? null;
};

const hasActiveFilters: Ref<boolean> = computed<boolean>((): boolean => {
    const isSearchActive: boolean = (search.value ?? '').trim().length > 0;

    const filters: (boolean | number | string | undefined)[] = [
        page.value,
        location.value,
        type.value,
        price.value,
        area.value,
        isFeatured.value,
    ];

    const hasActiveAnyFilter: boolean = filters.some(
        (filter: boolean | number | string | undefined): boolean =>
            filter !== undefined,
    );

    const hasActiveAnySelectedFilter: boolean =
        Object.keys(selectedFilters.value).length > 0;

    return isSearchActive || hasActiveAnyFilter || hasActiveAnySelectedFilter;
});

const doesntHaveActiveFilters: Ref<boolean> = computed<boolean>(
    (): boolean => !hasActiveFilters.value,
);

const clearFilters = (): void => {
    page.value = undefined;
    search.value = undefined;
    location.value = undefined;
    type.value = undefined;
    price.value = undefined;
    area.value = undefined;
    isFeatured.value = undefined;
    selectedFilters.value = {};

    applyFilters(true);
};
</script>

<template>
    <section class="bg-canvas px-4 py-8" id="search-property">
        <div class="container mx-auto px-4">
            <div class="mb-12 pl-4 text-left md:pl-36">
                <h1 class="mb-4 text-2xl font-bold text-ink md:text-3xl">
                    {{ t('properties.search.title') }}
                </h1>
                <p class="ml-0 max-w-6xl text-shade-400">
                    {{ t('properties.search.description') }}
                </p>
            </div>

            <div class="mx-auto mb-6 max-w-4xl py-8">
                <div class="relative">
                    <input
                        type="text"
                        v-model="search"
                        :placeholder="t('properties.search.placeholder')"
                        class="w-full truncate rounded-lg bg-shade-900 py-4 pr-16 pl-16 text-lg text-ink placeholder-shade-500 focus:ring-2 focus:ring-purple-600 focus:outline-hidden sm:pr-40 dark:bg-[#111]"
                        @keyup.enter="applyFilters()"
                    />
                    <button
                        @click="clearFilters()"
                        type="button"
                        :disabled="doesntHaveActiveFilters"
                        class="pointer-events-auto absolute top-1/2 left-2 z-20 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-lg bg-purple-500 text-white shadow-lg ring-1 ring-purple-300/60 hover:bg-purple-600 hover:ring-purple-400 focus:ring-2 focus:ring-purple-400 focus:outline-hidden"
                        :class="{
                            'cursor-not-allowed hover:bg-purple-600 hover:ring-purple-300/60':
                                doesntHaveActiveFilters,
                            'cursor-pointer': hasActiveFilters,
                        }"
                        :aria-label="t('properties.search.clear')"
                        :aria-disabled="doesntHaveActiveFilters"
                        :title="t('properties.search.clear')"
                    >
                        <TrashIcon class="h-5 w-5 text-ink" />
                    </button>
                    <button
                        @click="applyFilters()"
                        type="button"
                        :disabled="isSearching"
                        class="absolute top-1/2 right-2 flex -translate-y-1/2 items-center gap-2 rounded-lg bg-purple-600 px-3 py-3 text-xs font-medium text-white hover:bg-purple-700 sm:px-6 sm:text-sm"
                        :class="{
                            'cursor-not-allowed opacity-70': isSearching,
                            'cursor-pointer': !isSearching,
                        }"
                        :aria-busy="isSearching ? 'true' : 'false'"
                    >
                        <SearchIcon class="text-ink" />
                        <span class="hidden sm:inline">{{
                            isSearching
                                ? t('properties.search.searching')
                                : t('properties.search.submit')
                        }}</span>
                    </button>
                </div>
            </div>

            <div>
                <div
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5"
                >
                    <SearchFilterCard
                        v-for="filterCard in filterCards"
                        :key="filterCard.id"
                        :card="filterCard"
                        :selected-value="getSelectedValue(filterCard)"
                        @option-selected="handleOptionSelected"
                    />
                </div>

                <Properties :properties="properties" :filters="filters" />
            </div>
        </div>
    </section>
</template>
