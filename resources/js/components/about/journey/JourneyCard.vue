<script setup lang="ts">
import { t } from '@/lib/translations';
import type { JourneyCardInterface } from '@/types/app/interfaces/JourneyCardInterface';

defineProps<{
    card: JourneyCardInterface;
}>();
</script>

<template>
    <div
        class="rounded-lg border border-shade-neutral-800 bg-shade-900/50 p-6 transition-all duration-300 hover:border-purple-500/50"
    >
        <h3 class="mb-2 text-2xl font-bold md:text-4xl">
            {{ card.title }}
        </h3>
        <p class="text-shade-400">{{ t(card.subtitle) }}</p>
    </div>
</template>
