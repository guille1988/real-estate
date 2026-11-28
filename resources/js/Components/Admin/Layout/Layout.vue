<template>
    <div class="min-h-screen bg-gray-900 text-white">
        <Sidebar v-model:open="open" />

        <div class="lg:pl-72">
            <Topbar v-model:open="open" />

            <main class="h-[calc(100vh-4rem)] overflow-auto py-6">
                <div class="h-full min-h-0 px-4 sm:px-6 lg:px-8">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { Page } from '@inertiajs/core';
import { usePage } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { onMounted, ref } from 'vue';

import Sidebar from '@/Components/Admin/Layout/Sidebar/Sidebar.vue';
import Topbar from '@/Components/Admin/Layout/Topbar/Topbar.vue';
import { displayErrors } from '@/Lib/errorHandling';
import type { PageProps } from '@/Types/Core';

const open: Ref<boolean> = ref<boolean>(false);

const page: Page<PageProps> = usePage();

/*
 * Errors that arrive with the page, such as the ones a form left in the
 * session before a full page load, are shown as soon as the page mounts.
 */
onMounted((): void => {
    displayErrors(page.props.errors);
});
</script>
