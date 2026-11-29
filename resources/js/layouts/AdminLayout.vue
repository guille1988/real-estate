<template>
    <div class="min-h-screen bg-gray-900 text-white">
        <Sidebar v-model:open="open" />

        <div class="lg:pl-72">
            <Topbar v-model:open="open" />

            <main class="h-[calc(100vh-4rem)] overflow-auto py-6" scroll-region>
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
import { onMounted, ref, watch } from 'vue';

import Sidebar from '@/components/admin/layout/sidebar/Sidebar.vue';
import Topbar from '@/components/admin/layout/topbar/Topbar.vue';
import { displayErrors } from '@/lib/errorHandling';
import type { PageProps } from '@/types/core';

const open: Ref<boolean> = ref<boolean>(false);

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

// The layout stays mounted between pages, so the sidebar of small screens closes on every visit.
watch(
    (): string => page.url,
    (): void => {
        open.value = false;
    },
);
</script>
