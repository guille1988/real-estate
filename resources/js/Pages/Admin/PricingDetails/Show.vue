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
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Show from '@/Components/Admin/PricingDetails/Show.vue';
import type { ShowPricingDetailInterface } from '@/Types/Admin/Interfaces/ShowPricingDetailInterface';

defineProps<{
    pricingDetail: ShowPricingDetailInterface;
}>();
</script>
