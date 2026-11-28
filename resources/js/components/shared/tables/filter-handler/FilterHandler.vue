<template>
    <div class="relative inline-flex" ref="container">
        <button
            type="button"
            class="inline-flex items-center gap-2 rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-white/10 ring-inset hover:bg-purple-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
            @click="toggle"
            :aria-expanded="isOpen ? 'true' : 'false'"
        >
            <FunnelIcon class="size-5" />
            <span>{{ label }}</span>
            <span
                v-if="activeCount > 0"
                class="ml-1 inline-flex items-center rounded-full bg-purple-500/20 px-2 py-0.5 text-xs font-medium text-purple-200 ring-1 ring-purple-300/30 ring-inset"
            >
                {{ activeCount }}
            </span>
        </button>

        <div
            v-if="isOpen"
            class="fixed inset-x-4 top-20 z-20 rounded-lg border border-white/10 bg-gray-800/90 p-3 text-sm text-gray-200 shadow-xl backdrop-blur supports-backdrop-filter:bg-gray-800/70 sm:absolute sm:inset-auto sm:top-auto sm:right-0 sm:mt-2 sm:w-72 sm:origin-top-right"
        >
            <div class="flex items-center justify-between pb-2">
                <p class="text-xs tracking-wide text-gray-400 uppercase">
                    {{ label }}
                </p>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="rounded-md p-1 text-gray-300 hover:bg-white/10 hover:text-white"
                        aria-label="Close filters"
                        title="Close"
                        @click="closeDropdown"
                    >
                        <XMarkIcon class="size-4" />
                    </button>
                    <button
                        type="button"
                        class="text-xs font-medium text-purple-300 hover:text-purple-200"
                        @click="clear"
                    >
                        Clear
                    </button>
                    <button
                        type="button"
                        class="rounded-md bg-purple-600 px-2 py-1 text-xs font-semibold text-white hover:bg-purple-500"
                        @click="apply"
                    >
                        Apply
                    </button>
                </div>
            </div>

            <div
                class="max-h-[60vh] space-y-3 overflow-y-auto pr-1 sm:max-h-80"
            >
                <div v-if="filtersAreEmpty()">
                    <p class="text-gray-400">No filters configured.</p>
                </div>

                <div v-else v-for="(options, name) in filters" :key="name">
                    <Filter
                        :modelValue="getSelected(name)"
                        @update:modelValue="onUpdate(name, $event)"
                        :label="formatLabel(name)"
                        :options="options"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { FunnelIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import type { Page } from '@inertiajs/core';
import { router, usePage } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

import Filter from '@/components/shared/tables/filter-handler/Filter.vue';
import type { FiltersInterface } from '@/types/admin/interfaces/FiltersInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';
import type { PageProps } from '@/types/core';

const { filters } = defineProps<FiltersInterface>();

const page: Page<PageProps> = usePage();
const label: string = 'Filters';
const isOpen: Ref<boolean> = ref<boolean>(false);
const container: Ref<HTMLElement | null> = ref<HTMLElement | null>(null);
const selected: Ref<Record<string, boolean | number | string>> = ref({});

const filtersAreEmpty = (): boolean => Object.keys(filters).length === 0;

const getSelected = (name: string): boolean | number | string | '' => {
    return selected.value[name] ?? '';
};

const onUpdate = (name: string, value: boolean | number | string): void => {
    selected.value[name] = value;
};

const isSet = (value: undefined | null | boolean | number | string): boolean =>
    value !== '' && value !== undefined && value !== null;

const initializeSelectedFromQuery = (): void => {
    const params: URLSearchParams = new URLSearchParams(window.location.search);

    Object.entries(filters).forEach(
        ([name, options]: [
            string,
            OptionInterface<number | string>[],
        ]): void => {
            const raw = params.get(name);

            if (raw === null) {
                return;
            }

            const match = options.find(
                (option: OptionInterface<number | string>) =>
                    String(option.value) === String(raw),
            );

            selected.value[name] = match ? match.value : raw;
        },
    );
};

const activeCount = computed<number>((): number => {
    const url: string = page.url as unknown as string;
    const query: string = url.split('?').at(1) ?? '';
    const params: URLSearchParams = new URLSearchParams(query);

    let count: number = 0;

    Object.keys(filters).forEach((name: string): void => {
        const raw: string | null = params.get(name);

        if (isSet(raw)) {
            count += 1;
        }
    });

    return count;
});

const formatLabel = (name: string): string => {
    return name
        .replace(/([A-Z])/g, ' $1')
        .replace(/^./, (word: string) => word.toUpperCase())
        .trim();
};

const toggle = (): void => {
    isOpen.value = !isOpen.value;
};

const handleClickOutside = (event: MouseEvent): void => {
    const value: HTMLElement | null = container.value;

    if (!value) {
        return;
    }

    if (isOpen.value && !value.contains(event.target as Node)) {
        isOpen.value = false;
    }
};

const apply = (): void => {
    const urlParams: URLSearchParams = new URLSearchParams(
        window.location.search,
    );

    Object.entries(selected.value).forEach(
        ([key, value]: [string, boolean | number | string]): void => {
            if (isSet(value)) {
                urlParams.set(key, String(value));
            } else {
                urlParams.delete(key);
            }
        },
    );

    const mergedParams: Record<string, string> = {};

    urlParams.forEach((value: string, key: string): void => {
        mergedParams[key] = value;
    });

    router.get(window.location.pathname, mergedParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
    });

    isOpen.value = false;
};

const clear = (): void => {
    selected.value = {};

    const url: string = page.url as unknown as string;
    const query: string = url.split('?').at(1) ?? '';
    const params: URLSearchParams = new URLSearchParams(query);

    Object.keys(filters).forEach((name: string): void => {
        params.delete(name);
    });

    const remaining: Record<string, string> = {};

    params.forEach((value: string, key: string): void => {
        if (isSet(value)) {
            remaining[key] = value;
        }
    });

    router.get(window.location.pathname, remaining, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
    });
};

const closeDropdown = (): void => {
    isOpen.value = false;
};

watch(
    (): string => page.url,
    (): void => {
        initializeSelectedFromQuery();
    },
);

onMounted((): void => {
    document.addEventListener('click', handleClickOutside);
    initializeSelectedFromQuery();
});

onBeforeUnmount((): void => {
    document.removeEventListener('click', handleClickOutside);
});
</script>
