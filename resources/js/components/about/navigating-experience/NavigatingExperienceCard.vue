<script setup lang="ts">
import { t } from '@/lib/translations';
import type { NavigatingExperienceCardInterface } from '@/types/app/interfaces/NavigatingExperienceCardInterface';

const { card }: { card: NavigatingExperienceCardInterface } = defineProps<{
    card: NavigatingExperienceCardInterface;
}>();

const getStep = (): string => (card.id < 10 ? '0' + card.id : String(card.id));
</script>

<template>
    <div
        class="relative rounded-lg border border-shade-neutral-800 bg-shade-900/50 p-8 transition-all duration-300 hover:border-purple-500/50"
    >
        <div class="absolute top-0 left-0 h-1 w-16 bg-purple-600"></div>
        <span class="mb-4 block text-sm text-shade-400">{{
            t('about.experience.step', { step: getStep() })
        }}</span>
        <h3 class="mb-4 font-bold">{{ t(card.title) }}</h3>
        <p class="text-shade-400">{{ t(card.description) }}</p>
    </div>
</template>
