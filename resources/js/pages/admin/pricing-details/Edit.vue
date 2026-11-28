<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Edit
                :pricingDetail="pricingDetail"
                :categories="categories"
                :properties="properties"
            />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/admin/layout/Layout.vue';
import Edit from '@/components/admin/pricing-details/Edit.vue';
import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';
import type { EditPricingDetailInterface } from '@/types/admin/interfaces/EditPricingDetailInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    pricingDetail: EditPricingDetailInterface;
    categories: OptionInterface<PricingDetailCategoryEnum>[];
    properties: OptionInterface<number | string>[];
}>();
</script>
