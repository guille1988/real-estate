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
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Index from '@/Components/Admin/PropertyMessages/Index.vue';
import type { IndexPropertyMessageInterface } from '@/Types/Admin/Interfaces/IndexPropertyMessageInterface';
import type { PaginatedInterface } from '@/Types/Admin/Interfaces/PaginatedInterface';
import type { PropertyMessageBudgetEnum } from '@/Types/App/Enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    propertyMessages: PaginatedInterface<IndexPropertyMessageInterface>;
    propertyTypes: OptionInterface<PropertyTypeEnum>[];
    budget: OptionInterface<PropertyMessageBudgetEnum>[];
}>();
</script>
