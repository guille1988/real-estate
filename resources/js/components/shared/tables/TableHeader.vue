<script setup lang="ts">
import { ChevronDownIcon } from '@heroicons/vue/20/solid';
import { router, usePage } from '@inertiajs/vue3';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import { SortDirectionEnum } from '@/types/admin/enums/SortDirectionEnum';

const {
    label,
    column,
    sort = true,
}: { label: string; column: string; sort?: boolean } = defineProps<{
    label: string;
    column: string;
    sort?: boolean;
}>();

const sortKey: string = 'sort';
const dirKey: string = 'direction';

const currentSortBy: ComputedRef<null | string> = computed((): null | string =>
    currentQuery().get(sortKey),
);
const currentSortDirRaw: ComputedRef<null | string> = computed(
    (): null | string => currentQuery().get(dirKey),
);
const currentSortDir: ComputedRef<SortDirectionEnum> = computed(
    (): SortDirectionEnum =>
        currentSortDirRaw.value === SortDirectionEnum.Asc
            ? SortDirectionEnum.Asc
            : SortDirectionEnum.Desc,
);

const isActive: ComputedRef<boolean> = computed(
    (): boolean => currentSortBy.value === column,
);

const sortDirLocal: ComputedRef<SortDirectionEnum> = computed(
    (): SortDirectionEnum =>
        isActive.value ? currentSortDir.value : SortDirectionEnum.Desc,
);

const currentQuery = (): URLSearchParams => {
    const url: string = usePage().url;

    return new URLSearchParams(url.includes('?') ? url.split('?')[1] : '');
};

const toObject = (params: URLSearchParams): Record<string, string> => {
    const object: Record<string, string> = {};

    params.forEach((value: string, key: string): void => {
        object[key] = value;
    });

    return object;
};

const onClick = (): void => {
    const params: URLSearchParams = currentQuery();
    const data: Record<string, string> = toObject(params);

    if (isActive.value) {
        data[dirKey] =
            currentSortDir.value === SortDirectionEnum.Asc
                ? SortDirectionEnum.Desc
                : SortDirectionEnum.Asc;
    } else {
        data[sortKey] = column;
        data[dirKey] = SortDirectionEnum.Desc;
    }

    router.get(window.location.pathname, data, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};
</script>

<template>
    <th
        scope="col"
        class="px-4 py-3.5 text-left text-sm font-semibold text-ink"
    >
        <button
            type="button"
            class="group inline-flex items-center gap-1 text-left"
            @click="onClick"
        >
            <span>{{ label }}</span>
            <ChevronDownIcon
                v-if="sort"
                class="size-4 text-purple-600 transition-transform group-hover:text-ink dark:text-purple-500"
                :class="{
                    'text-ink': isActive,
                    'rotate-180': isActive && sortDirLocal === 'asc',
                }"
                aria-hidden="true"
            />
        </button>
    </th>
</template>
