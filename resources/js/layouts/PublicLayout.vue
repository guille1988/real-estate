<template>
    <div class="flex min-h-screen flex-col bg-gray-900 text-white">
        <Navbar />
        <slot />
        <Footer />
    </div>
</template>

<script lang="ts" setup>
import type { Page } from '@inertiajs/core';
import { usePage } from '@inertiajs/vue3';
import { onMounted, watch } from 'vue';

import Footer from '@/components/layout/footer/Footer.vue';
import Navbar from '@/components/layout/Navbar.vue';
import { displayErrors } from '@/lib/errorHandling';
import type { PageProps } from '@/types/core';

const page: Page<PageProps> = usePage();

/*
 * Errors that arrive with a page, such as the ones a form left in the session
 * before a full page load or a redirect to another page, are shown when that
 * page appears. The layout stays mounted, so a new page is a new component.
 */
onMounted((): void => {
    displayErrors(page.props.errors);
});

watch(
    (): string => page.component,
    (): void => displayErrors(page.props.errors),
);
</script>
