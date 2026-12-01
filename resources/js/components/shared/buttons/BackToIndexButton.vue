<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

import { t } from '@/lib/translations';

defineProps<{
    url: string;
}>();
</script>

<template>
    <div class="mt-4 sm:mt-0 sm:flex-none">
        <Link
            prefetch
            :href="url"
            class="block rounded-md bg-purple-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-purple-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
        >
            {{ t('shared.actions.back_to_index') }}
        </Link>
    </div>
</template>
