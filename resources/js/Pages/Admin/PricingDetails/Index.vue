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
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Index from '@/Components/Admin/PricingDetails/Index.vue';
import type { PricingDetailCategoryEnum } from '@/Types/Admin/Enums/PricingDetailCategoryEnum';
import type { IndexPricingDetailInterface } from '@/Types/Admin/Interfaces/IndexPricingDetailInterface';
import type { PaginatedInterface } from '@/Types/Admin/Interfaces/PaginatedInterface';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    pricingDetails: PaginatedInterface<IndexPricingDetailInterface>;
    categories: OptionInterface<PricingDetailCategoryEnum>[];
}>();
</script>
