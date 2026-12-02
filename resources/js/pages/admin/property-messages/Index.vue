<script setup lang="ts">
import Index from '@/components/admin/property-messages/Index.vue';
import type { IndexPropertyMessageInterface } from '@/types/admin/interfaces/IndexPropertyMessageInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    propertyMessages: PaginatedInterface<IndexPropertyMessageInterface>;
    propertyTypes: OptionInterface<PropertyTypeEnum>[];
    budgets: OptionInterface<PropertyMessageBudgetEnum>[];
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-canvas p-4 text-ink md:p-6"
    >
        <Index
            :propertyMessages="propertyMessages"
            :propertyTypes="propertyTypes"
            :budgets="budgets"
        />
    </div>
</template>
