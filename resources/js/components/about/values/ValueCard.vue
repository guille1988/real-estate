<script setup lang="ts">
import { type Component } from 'vue';

import { iconComponent } from '@/lib/icon';
import { t } from '@/lib/translations';
import type { ValueCardInterface } from '@/types/app/interfaces/ValueCardInterface';

const { card }: { card: ValueCardInterface } = defineProps<{
    card: ValueCardInterface;
}>();

const icon: Component = iconComponent(card.icon);
</script>

<template>
    <div
        class="rounded-lg border border-shade-neutral-800 bg-shade-900/50 p-6 transition-all duration-300 hover:border-purple-500/50"
    >
        <div class="flex items-start gap-4">
            <div
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-purple-600/20"
            >
                <component
                    :is="icon"
                    class="h-6 w-6 text-purple-600 dark:text-purple-500"
                />
            </div>
            <div class="flex flex-col">
                <h3 class="font-semibold">{{ t(card.title) }}</h3>
                <p class="mt-2 text-shade-400">{{ t(card.description) }}</p>
            </div>
        </div>
    </div>
</template>
