<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Show :pricingDetail="pricingDetail" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/admin/layout/Layout.vue';
import Show from '@/components/admin/pricing-details/Show.vue';
import type { ShowPricingDetailInterface } from '@/types/admin/interfaces/ShowPricingDetailInterface';

defineProps<{
    pricingDetail: ShowPricingDetailInterface;
}>();
</script>
