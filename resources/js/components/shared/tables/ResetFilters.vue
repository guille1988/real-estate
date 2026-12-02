<script setup lang="ts">
import { ArrowPathIcon } from '@heroicons/vue/24/outline';
import { router } from '@inertiajs/vue3';

import { t } from '@/lib/translations';

const resetFilters = (): void => {
    const answer: boolean = confirm(t('shared.table.confirm_reset_filters'));

    if (!answer) {
        return;
    }

    router.visit(window.location.pathname, { replace: true });
};
</script>

<template>
    <button
        type="button"
        :title="t('shared.table.reset_filters')"
        :aria-label="t('shared.table.reset_filters')"
        @click="resetFilters"
        class="block rounded-md bg-purple-600 p-2 text-white hover:bg-purple-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-600"
    >
        <ArrowPathIcon class="size-5" aria-hidden="true" />
    </button>
</template>
