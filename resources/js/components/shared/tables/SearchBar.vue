<script setup lang="ts">
import { MagnifyingGlassIcon, XMarkIcon } from '@heroicons/vue/24/outline';
import { router, usePage } from '@inertiajs/vue3';
import type { ComputedRef, Ref } from 'vue';
import { computed, onMounted, ref, watch } from 'vue';

import { t } from '@/lib/translations';

const page = usePage();
const searchValue: Ref<string> = ref<string>('');
const debounceId: Ref<number | null> = ref<number | null>(null);

/*
 * The search the table is showing. Typing only asks for the table again when
 * the text is different from it, so loading the page or clearing the field
 * does not send a second, identical request.
 */
const searchedValue: Ref<string> = ref<string>('');

const isTyping: ComputedRef<boolean> = computed(
    (): boolean => Boolean(searchValue.value) && searchValue.value.length > 0,
);

const readFromQuery = (): void => {
    const url: string = page.url;
    const query: string = url.split('?').at(1) ?? '';
    const params: URLSearchParams = new URLSearchParams(query);
    const raw: string | null = params.get('search');
    searchedValue.value = (raw ?? '').trim();
    searchValue.value = raw ?? '';
};

const visit = (search: string): void => {
    searchedValue.value = search.trim();

    const urlParams: URLSearchParams = new URLSearchParams(
        window.location.search,
    );

    if (search && search.trim().length > 0) {
        urlParams.set('search', search.trim());
    } else {
        urlParams.delete('search');
    }

    const mergedParams: Record<string, string> = {};

    urlParams.forEach((value: string, key: string): void => {
        mergedParams[key] = value;
    });

    router.get(window.location.pathname, mergedParams, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const onInput = (event: Event): void => {
    searchValue.value = (event.target as HTMLInputElement).value;
};

const onSubmit = (): void => {
    if (debounceId.value) {
        clearTimeout(debounceId.value);
        debounceId.value = null;
    }
    visit(String(searchValue.value ?? ''));
};

const onClear = (): void => {
    searchValue.value = '';
    visit('');
};

watch(
    (): string => searchValue.value,
    (value: string): void => {
        if (debounceId.value) {
            clearTimeout(debounceId.value);
        }
        debounceId.value = window.setTimeout((): void => {
            if (String(value ?? '').trim() === searchedValue.value) {
                return;
            }

            visit(String(value ?? ''));
        }, 300);
    },
);

watch(
    (): string => page.url,
    (): void => {
        readFromQuery();
    },
);

onMounted((): void => {
    readFromQuery();
});
</script>

<template>
    <div class="relative w-full">
        <span
            class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-shade-400"
        >
            <MagnifyingGlassIcon class="size-5" />
        </span>
        <input
            :value="searchValue"
            @input="onInput"
            @keydown.enter.prevent="onSubmit"
            :placeholder="t('shared.table.search_placeholder')"
            type="search"
            class="w-full rounded-md border border-ink/10 bg-shade-900/60 py-2 pr-9 pl-10 text-sm text-ink placeholder-shade-500 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-hidden"
            :aria-label="t('shared.table.search')"
        />
        <button
            v-if="isTyping"
            type="button"
            class="absolute top-1/2 right-2 -translate-y-1/2 rounded p-1 text-shade-400 hover:bg-ink/10 hover:text-ink"
            :aria-label="t('shared.table.clear_search')"
            :title="t('shared.table.clear')"
            @click="onClear"
        >
            <XMarkIcon class="size-4" />
        </button>
    </div>
</template>
