<template>
    <div
        class="rounded-lg border border-neutral-800 bg-gray-900/60 p-6 transition-all duration-300 hover:border-purple-500/50"
    >
        <h3 class="text-3xl font-bold">{{ card.stat }}</h3>
        <p class="text-gray-400">{{ card.description }}</p>
    </div>
</template>

<script setup lang="ts">
import type { StatCardInterface } from '@/Types/App/Interfaces/StatCardInterface';

defineProps<{
    card: StatCardInterface;
}>();
</script>
