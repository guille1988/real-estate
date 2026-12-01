<script setup lang="ts">
import { t } from '@/lib/translations';
defineProps<{
    house: string;
}>();
</script>

<template>
    <div class="lg:col-span-5">
        <div
            class="flex h-full w-full items-center justify-center lg:justify-end"
        >
            <img
                :src="house"
                :alt="t('about.journey.image')"
                class="mx-auto h-auto w-11/12 rounded-2xl object-contain shadow-xl shadow-purple-900/25 dark:shadow-none"
            />
        </div>
    </div>
</template>
