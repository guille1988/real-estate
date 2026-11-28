<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Index
                :properties="properties"
                :types="types"
                :bathrooms="bathrooms"
                :bedrooms="bedrooms"
                :locations="locations"
            />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/admin/layout/Layout.vue';
import Index from '@/components/admin/properties/Index.vue';
import type { IndexPropertyInterface } from '@/types/admin/interfaces/IndexPropertyInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    properties: PaginatedInterface<IndexPropertyInterface>;
    types: OptionInterface<PropertyTypeEnum>[];
    bathrooms: OptionInterface<number>[];
    bedrooms: OptionInterface<number>[];
    locations: OptionInterface<PropertyLocationEnum>[];
}>();
</script>
