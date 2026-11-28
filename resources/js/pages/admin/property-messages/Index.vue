<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Index
                :propertyMessages="propertyMessages"
                :propertyTypes="propertyTypes"
                :budget="budget"
            />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/admin/layout/Layout.vue';
import Index from '@/components/admin/property-messages/Index.vue';
import type { IndexPropertyMessageInterface } from '@/types/admin/interfaces/IndexPropertyMessageInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    propertyMessages: PaginatedInterface<IndexPropertyMessageInterface>;
    propertyTypes: OptionInterface<PropertyTypeEnum>[];
    budget: OptionInterface<PropertyMessageBudgetEnum>[];
}>();
</script>
