<script setup lang="ts">
import { t } from '@/lib/translations';
import type { AchievementCardInterface } from '@/types/app/interfaces/AchievementCardInterface';

defineProps<{
    card: AchievementCardInterface;
}>();
</script>

<template>
    <div
        class="rounded-lg border border-shade-neutral-800 bg-shade-900/50 p-8 transition-all duration-300 hover:border-purple-500/50"
    >
        <h3 class="mb-4 font-bold">{{ t(card.title) }}</h3>
        <p class="text-shade-400">{{ t(card.content) }}</p>
    </div>
</template>
