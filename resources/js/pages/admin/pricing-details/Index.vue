<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Index :pricingDetails="pricingDetails" :categories="categories" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/admin/layout/Layout.vue';
import Index from '@/components/admin/pricing-details/Index.vue';
import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';
import type { IndexPricingDetailInterface } from '@/types/admin/interfaces/IndexPricingDetailInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    pricingDetails: PaginatedInterface<IndexPricingDetailInterface>;
    categories: OptionInterface<PricingDetailCategoryEnum>[];
}>();
</script>
