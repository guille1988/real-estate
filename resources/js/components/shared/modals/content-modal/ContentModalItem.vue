<script setup lang="ts">
import type { ContentModalItemInterface } from '@/types/app/interfaces/ContentModalItemInterface';

const { item }: { item: ContentModalItemInterface } = defineProps<{
    item: ContentModalItemInterface;
}>();
</script>

<template>
    <div>
        <h3
            class="mt-6 text-xl font-semibold text-purple-600 dark:text-purple-400"
        >
            {{ item.subtitle }}
        </h3>

        <p
            v-for="(paragraph, index) in item.paragraphs"
            :key="index"
            class="whitespace-pre-line"
            :class="{ 'mt-4': index > 0 }"
        >
            {{ paragraph }}
        </p>
    </div>
</template>
