<script setup lang="ts">
import { t } from '@/lib/translations';
import type { StatCardInterface } from '@/types/app/interfaces/StatCardInterface';

defineProps<{
    card: StatCardInterface;
}>();
</script>

<template>
    <div
        class="rounded-lg border border-shade-neutral-800 bg-shade-900/60 p-6 transition-all duration-300 hover:border-purple-500/50"
    >
        <h3 class="text-3xl font-bold">{{ card.stat }}</h3>
        <p class="text-shade-400">{{ t(card.description) }}</p>
    </div>
</template>
