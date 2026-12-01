<script setup lang="ts">
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/20/solid';
import { Link } from '@inertiajs/vue3';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import { t } from '@/lib/translations';
import type { PaginationLinksInterface } from '@/types/admin/interfaces/PaginationLinksInterface';

const {
    total,
    from,
    to,
    links,
    prevPageUrl,
    nextPageUrl,
}: {
    total: number;
    from: number | null;
    to: number | null;
    links: PaginationLinksInterface[];
    prevPageUrl: string | null;
    nextPageUrl: string | null;
} = defineProps<{
    total: number;
    from: number | null;
    to: number | null;
    links: PaginationLinksInterface[];
    prevPageUrl: string | null;
    nextPageUrl: string | null;
}>();

const numberClass: string =
    'relative inline-flex items-center border border-ink/20 px-4 py-2 text-sm font-semibold text-shade-200 hover:bg-ink/5 hover:text-purple-600 dark:hover:text-purple-500 focus:z-20 focus:outline-offset-0';

const separatorClass: string =
    'relative inline-flex items-center border border-ink/20 px-4 py-2 text-sm font-semibold text-shade-400 cursor-default select-none';

const allLinks: ComputedRef<PaginationLinksInterface[]> = computed(
    (): PaginationLinksInterface[] => {
        return links.slice(1, links.length - 1);
    },
);

const isSeparator = (page?: null | number): boolean =>
    page === null || page === undefined;

const getClass = (active: boolean): string => {
    return active
        ? 'relative z-10 inline-flex items-center bg-purple-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500'
        : numberClass;
};
</script>

<template>
    <div
        class="flex items-center justify-between border-t border-ink/10 px-4 py-3 sm:px-6"
    >
        <div class="flex flex-1 justify-between sm:hidden">
            <Link
                v-if="Boolean(prevPageUrl)"
                :href="prevPageUrl ?? '#'"
                class="relative inline-flex items-center rounded-md border border-ink/10 bg-ink/5 px-4 py-2 text-sm font-medium text-shade-200 hover:bg-ink/10"
                >{{ t('shared.table.previous') }}</Link
            >
            <Link
                v-if="Boolean(nextPageUrl)"
                :href="nextPageUrl ?? '#'"
                class="relative ml-3 inline-flex items-center rounded-md border border-ink/10 bg-ink/5 px-4 py-2 text-sm font-medium text-shade-200 hover:bg-ink/10"
                >{{ t('shared.table.next') }}</Link
            >
        </div>
        <div
            class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
        >
            <div>
                <p class="text-sm text-shade-300">
                    {{
                        t('shared.table.showing', {
                            from: from ?? 0,
                            to: to ?? 0,
                            total,
                        })
                    }}
                </p>
            </div>
            <div>
                <nav
                    class="isolate inline-flex -space-x-px rounded-md ring-1 ring-ink/20"
                    :aria-label="t('shared.table.pagination')"
                >
                    <Link
                        v-if="Boolean(prevPageUrl)"
                        :href="prevPageUrl ?? '#'"
                        class="relative inline-flex items-center rounded-l-md border border-ink/20 px-2 py-2 text-shade-400 hover:bg-ink/5 hover:text-purple-600 focus:z-20 focus:outline-offset-0 dark:hover:text-purple-500"
                    >
                        <span class="sr-only">{{
                            t('shared.table.previous')
                        }}</span>
                        <ChevronLeftIcon class="size-5" aria-hidden="true" />
                    </Link>
                    <div v-for="link in allLinks" :key="link.label">
                        <span
                            v-if="isSeparator(link.page)"
                            :class="separatorClass"
                            aria-hidden="true"
                        >
                            {{ link.label }}
                        </span>
                        <Link
                            v-else
                            :href="link.url ?? '#'"
                            :class="getClass(link.active)"
                        >
                            {{ link.label }}
                        </Link>
                    </div>

                    <Link
                        v-if="Boolean(nextPageUrl)"
                        :href="nextPageUrl ?? '#'"
                        class="relative inline-flex items-center rounded-r-md border border-ink/20 px-2 py-2 text-shade-400 hover:bg-ink/5 hover:text-purple-600 focus:z-20 focus:outline-offset-0 dark:hover:text-purple-500"
                    >
                        <span class="sr-only">{{
                            t('shared.table.next')
                        }}</span>
                        <ChevronRightIcon class="size-5" aria-hidden="true" />
                    </Link>
                </nav>
            </div>
        </div>
    </div>
</template>
