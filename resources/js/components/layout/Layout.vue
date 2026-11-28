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
import { onMounted } from 'vue';

import Footer from '@/components/layout/footer/Footer.vue';
import Navbar from '@/components/layout/Navbar.vue';
import { displayErrors } from '@/lib/errorHandling';
import type { PageProps } from '@/types/core';

const page: Page<PageProps> = usePage();

/*
 * Errors that arrive with the page, such as the ones a form left in the
 * session before a full page load, are shown as soon as the page mounts.
 */
onMounted((): void => {
    displayErrors(page.props.errors);
});
</script>
