<script setup lang="ts">
import { ChevronDirectionEnum } from '@/types/app/enums/ChevronDirectionEnum';

const { direction }: { direction: ChevronDirectionEnum } = defineProps<{
    direction: ChevronDirectionEnum;
}>();

const getDirection = (): string => {
    const directions: Record<ChevronDirectionEnum, string> = {
        [ChevronDirectionEnum.Right]: 'M9 18l6-6-6-6',
        [ChevronDirectionEnum.Left]: 'M15 18l-6-6 6-6',
        [ChevronDirectionEnum.Down]: 'm6 9 6 6 6-6',
    };

    return directions[direction];
};
</script>

<template>
    <svg
        class="h-6 w-6"
        viewBox="0 0 24 24"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
    >
        <path
            :d="getDirection()"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
    </svg>
</template>
