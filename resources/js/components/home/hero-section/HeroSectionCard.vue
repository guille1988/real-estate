<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { type Component } from 'vue';

import ArrowIcon from '@/components/icons/ArrowIcon.vue';
import { iconComponent } from '@/lib/icon';
import { t } from '@/lib/translations';
import { ArrowDirectionEnum } from '@/types/app/enums/ArrowDirectionEnum';
import type { HeroSectionCardInterface } from '@/types/app/interfaces/HeroSectionCardInterface';

const { card }: { card: HeroSectionCardInterface } = defineProps<{
    card: HeroSectionCardInterface;
}>();

const icon: Component = iconComponent(card.icon);
</script>

<template>
    <Link prefetch :href="card.url">
        <div
            class="relative cursor-pointer rounded-lg border border-transparent bg-shade-900/60 p-6 transition-all duration-300 hover:border-purple-600"
        >
            <div class="mb-12 flex items-start justify-between">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-full border border-purple-600 bg-canvas/60"
                >
                    <component
                        :is="icon"
                        class="h-6 w-6 text-purple-600 dark:text-purple-500"
                    />
                </div>
                <ArrowIcon
                    class="h-5 w-5"
                    :direction="ArrowDirectionEnum.Right"
                />
            </div>
            <h3 class="font-medium">{{ t(card.description) }}</h3>
        </div>
    </Link>
</template>
