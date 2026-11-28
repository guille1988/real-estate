<template>
    <section
        class="flex min-h-screen items-center justify-center bg-black pb-32 text-white"
    >
        <div class="container mx-auto px-6 py-16 text-center">
            <div
                class="mx-auto mb-8 flex h-24 w-24 items-center justify-center rounded-2xl bg-purple-600/10 ring-1 ring-purple-600/30"
            >
                <RealEstateIcon />
            </div>

            <p class="text-sm tracking-widest text-purple-400 uppercase">
                Error {{ statusCode }}
            </p>

            <h1 class="mt-2 text-4xl font-bold sm:text-5xl">
                {{ error.title }}
            </h1>
            <p
                class="mx-auto mt-5 max-w-3xl text-base text-gray-400 sm:text-lg"
            >
                {{ error.description }}
            </p>

            <div
                class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row"
            >
                <Link
                    prefetch
                    :href="HomeController.url()"
                    class="inline-flex items-center justify-center rounded-md bg-purple-600 px-8 py-3 text-base font-medium text-white transition-colors hover:bg-purple-500"
                >
                    Go to homepage
                </Link>
                <button
                    type="button"
                    @click="goBack()"
                    class="inline-flex items-center justify-center rounded-md border border-purple-600/50 px-8 py-3 text-base font-medium text-white/90 transition-colors hover:border-purple-500 hover:text-white"
                >
                    Go back
                </button>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import RealEstateIcon from '@/Components/Icons/RealEstateIcon.vue';
import HomeController from '@/Routes/actions/App/Http/Controllers/HomeController';
import type { ErrorPageInterface } from '@/Types/App/Interfaces/ErrorPageInterface';

const { statusCode }: { statusCode: number } = defineProps<{
    statusCode: number;
}>();

const serverError: ErrorPageInterface = {
    title: 'Server Error',
    description: 'Whoops, something went wrong on our servers.',
};

const errorsByStatusCode: Record<number, ErrorPageInterface> = {
    503: {
        title: 'Service Unavailable',
        description:
            'Sorry, we are doing some maintenance. Please check back soon.',
    },
    500: serverError,
    404: {
        title: 'Page Not Found',
        description: 'Sorry, the page you are looking for could not be found.',
    },
    403: {
        title: 'Forbidden',
        description: 'Sorry, you are forbidden from accessing this page.',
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
