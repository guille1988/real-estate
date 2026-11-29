<template>
    <div class="flex min-h-screen flex-col bg-gray-900 text-white">
        <Navbar />
        <slot />
        <Footer />
    </div>
</template>

<script lang="ts" setup>
import { usePage } from '@inertiajs/vue3';
import { onMounted, watch } from 'vue';

import Footer from '@/components/layout/footer/Footer.vue';
import Navbar from '@/components/layout/Navbar.vue';
import { displayErrors } from '@/lib/errorHandling';

const page = usePage();

onMounted((): void => {
    displayErrors(page.props.errors);
});

watch(
    (): string => page.component,
    (): void => displayErrors(page.props.errors),
);
</script>
