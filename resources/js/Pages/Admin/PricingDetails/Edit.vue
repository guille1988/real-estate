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
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Edit from '@/Components/Admin/PricingDetails/Edit.vue';
import type { PricingDetailCategoryEnum } from '@/Types/Admin/Enums/PricingDetailCategoryEnum';
import type { EditPricingDetailInterface } from '@/Types/Admin/Interfaces/EditPricingDetailInterface';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    pricingDetail: EditPricingDetailInterface;
    categories: OptionInterface<PricingDetailCategoryEnum>[];
    properties: OptionInterface<number | string>[];
}>();
</script>
