<script setup lang="ts">
import type { TeamInterface } from '@/types/app/interfaces/TeamInterface';

defineProps<{
    card: TeamInterface;
}>();
</script>

<template>
    <div
        class="overflow-hidden rounded-lg border border-shade-800 bg-shade-900/50 transition-all duration-300 hover:-translate-y-1 hover:border-purple-900/30 hover:shadow-lg hover:shadow-purple-900/20"
    >
        <img
            :src="card.thumbnail"
            loading="lazy"
            decoding="async"
            :alt="card.name"
            class="h-64 w-full object-cover"
        />
        <div class="flex h-[120px] flex-col items-center justify-center px-0">
            <h3 class="text-center font-bold">
                {{ card.name }}
            </h3>
            <p class="text-center text-sm text-shade-400">
                {{ card.position }}
            </p>
        </div>
    </div>
</template>
