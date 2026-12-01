<script setup lang="ts">
import { t } from '@/lib/translations';
import type { PropertyDescriptionInterface } from '@/types/app/interfaces/PropertyDescriptionInterface';

const { card }: { card: PropertyDescriptionInterface } = defineProps<{
    card: PropertyDescriptionInterface;
}>();
</script>

<template>
    <div class="rounded-lg bg-shade-900/50 p-4 text-center">
        <div class="mb-2 flex items-center justify-center">
            <component :is="card.icon" class="h-6 w-6 text-ink" />
        </div>
        <div class="text-sm text-shade-400">{{ t(card.title) }}</div>
        <div class="font-semibold">{{ card.description }}</div>
    </div>
</template>
