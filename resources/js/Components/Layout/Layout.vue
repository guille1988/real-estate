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

import Footer from '@/Components/Layout/Footer/Footer.vue';
import Navbar from '@/Components/Layout/Navbar.vue';
import { displayErrors } from '@/Lib/errorHandling';
import type { PageProps } from '@/Types/Core';

const page: Page<PageProps> = usePage();

/*
 * Errors that arrive with the page, such as the ones a form left in the
 * session before a full page load, are shown as soon as the page mounts.
 */
onMounted((): void => {
    displayErrors(page.props.errors);
});
</script>
