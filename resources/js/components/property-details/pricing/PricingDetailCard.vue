<script setup lang="ts">
import type { PricingDetailInterface } from '@/types/app/interfaces/PricingDetailInterface';

defineProps<{
    detail: PricingDetailInterface;
    hasBorder: boolean;
}>();
</script>

<template>
    <div
        class="flex items-start justify-between"
        :class="{ 'border-b border-shade-neutral-700 pb-4': hasBorder }"
    >
        <div>
            <h5 class="mb-1 font-medium">
                {{ detail.name }}
            </h5>
            <p v-if="detail.description" class="text-sm text-shade-400">
                {{ detail.description }}
            </p>
        </div>
        <p class="font-medium" :class="{ 'text-shade-400': !detail.hasPrice }">
            {{ detail.price }}
        </p>
    </div>
</template>
