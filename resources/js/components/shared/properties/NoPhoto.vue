<script setup lang="ts">
import { PhotoIcon } from '@heroicons/vue/24/outline';

import { t } from '@/lib/translations';

// A property without a photo shows this box in its place, in the colors of the appearance and the language of the page.
withDefaults(
    defineProps<{
        // A small thumbnail, such as the one of a row of the panel, has room for the icon only.
        compact?: boolean;
    }>(),
    {
        compact: false,
    },
);
</script>

<template>
    <div
        role="img"
        :aria-label="t('shared.no_image')"
        class="flex flex-col items-center justify-center gap-2 bg-shade-800/60 text-shade-400"
    >
        <PhotoIcon :class="compact ? 'size-5' : 'size-14'" aria-hidden="true" />
        <span v-if="!compact" class="text-sm">
            {{ t('shared.no_image') }}
        </span>
    </div>
</template>
