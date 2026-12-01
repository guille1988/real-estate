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
            class="group relative cursor-pointer border border-shade-neutral-800 bg-shade-neutral-900/30 p-6 transition-colors duration-300 hover:border-purple-500/50"
        >
            <div class="absolute top-4 right-4">
                <ArrowIcon
                    class="h-5 w-5 text-shade-600 transition-colors duration-300 group-hover:text-purple-600 dark:group-hover:text-purple-500"
                    :direction="ArrowDirectionEnum.Right"
                />
            </div>

            <div class="flex flex-col items-center">
                <div
                    class="mb-8 flex h-14 w-14 items-center justify-center rounded-full bg-purple-500/10"
                >
                    <component
                        :is="icon"
                        class="h-8 w-8 text-purple-600 dark:text-purple-500"
                    />
                </div>
                <h3 class="text-center font-medium">
                    {{ t(card.description) }}
                </h3>
            </div>
        </div>
    </Link>
</template>
