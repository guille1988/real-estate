<script setup lang="ts">
import Create from '@/components/admin/pricing-details/Create.vue';
import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    properties: OptionInterface<number | string>[];
    categories: OptionInterface<PricingDetailCategoryEnum>[];
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
    >
        <Create :properties="properties" :categories="categories" />
    </div>
</template>
