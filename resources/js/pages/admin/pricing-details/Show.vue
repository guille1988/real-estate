<script setup lang="ts">
import Show from '@/components/admin/pricing-details/Show.vue';
import type { ShowPricingDetailInterface } from '@/types/admin/interfaces/ShowPricingDetailInterface';

defineProps<{
    pricingDetail: ShowPricingDetailInterface;
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
    >
        <Show :pricingDetail="pricingDetail" />
    </div>
</template>
