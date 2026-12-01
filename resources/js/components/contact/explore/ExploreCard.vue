<script setup lang="ts">
import { t } from '@/lib/translations';
import type { ExploreCardInterface } from '@/types/app/interfaces/ExploreCardInterface';

const { card }: { card: ExploreCardInterface } = defineProps<{
    card: ExploreCardInterface;
}>();

const getClass = (): string =>
    'overflow-hidden rounded-lg ' + (card.isSplit ? 'h-64 sm:h-72' : 'flex-1');
</script>

<template>
    <div :class="getClass()">
        <img
            :src="card.image"
            loading="lazy"
            decoding="async"
            :alt="t(card.alt)"
            class="h-full w-full object-cover"
        />
    </div>
</template>
