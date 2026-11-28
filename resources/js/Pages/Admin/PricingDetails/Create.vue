<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Create :properties="properties" :categories="categories" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Create from '@/Components/Admin/PricingDetails/Create.vue';
import type { PricingDetailCategoryEnum } from '@/Types/Admin/Enums/PricingDetailCategoryEnum';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    properties: OptionInterface<number | string>[];
    categories: OptionInterface<PricingDetailCategoryEnum>[];
}>();
</script>
