<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import HomeController from '@/actions/App/Http/Controllers/HomeController';
import RealEstateIcon from '@/components/icons/RealEstateIcon.vue';
import { t } from '@/lib/translations';
import type { ErrorPageInterface } from '@/types/app/interfaces/ErrorPageInterface';

const { statusCode }: { statusCode: number } = defineProps<{
    statusCode: number;
}>();

const serverError: ErrorPageInterface = {
    title: 'errors.500.title',
    description: 'errors.500.description',
};

const errorsByStatusCode: Record<number, ErrorPageInterface> = {
    503: {
        title: 'errors.503.title',
        description: 'errors.503.description',
    },
    500: serverError,
    404: {
        title: 'errors.404.title',
        description: 'errors.404.description',
    },
    403: {
        title: 'errors.403.title',
        description: 'errors.403.description',
    },
};

const error: ComputedRef<ErrorPageInterface> = computed(
    (): ErrorPageInterface => errorsByStatusCode[statusCode] ?? serverError,
);

const goBack = (): void => {
    if (window.history.length > 1) {
        window.history.back();
        return;
    }

    router.visit(HomeController.url());
};
</script>

<template>
    <section
        class="flex min-h-screen items-center justify-center bg-canvas pb-32 text-ink"
    >
        <div class="container mx-auto px-6 py-16 text-center">
            <div
                class="mx-auto mb-8 flex h-24 w-24 items-center justify-center rounded-2xl bg-purple-600/10 ring-1 ring-purple-600/30"
            >
                <RealEstateIcon />
            </div>

            <p
                class="text-sm tracking-widest text-purple-600 uppercase dark:text-purple-400"
            >
                {{ t('errors.label', { status: statusCode }) }}
            </p>

            <h1 class="mt-2 text-4xl font-bold sm:text-5xl">
                {{ t(error.title) }}
            </h1>
            <p
                class="mx-auto mt-5 max-w-3xl text-base text-shade-400 sm:text-lg"
            >
                {{ t(error.description) }}
            </p>

            <div
                class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row"
            >
                <Link
                    prefetch
                    :href="HomeController.url()"
                    class="inline-flex items-center justify-center rounded-md bg-purple-600 px-8 py-3 text-base font-medium text-white transition-colors hover:bg-purple-500"
                >
                    {{ t('errors.home') }}
                </Link>
                <button
                    type="button"
                    @click="goBack()"
                    class="inline-flex items-center justify-center rounded-md border border-purple-600/50 px-8 py-3 text-base font-medium text-ink/90 transition-colors hover:border-purple-500 hover:text-ink"
                >
                    {{ t('errors.back') }}
                </button>
            </div>
        </div>
    </section>
</template>
