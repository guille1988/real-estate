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
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Index from '@/Components/Admin/Properties/Index.vue';
import type { IndexPropertyInterface } from '@/Types/Admin/Interfaces/IndexPropertyInterface';
import type { PaginatedInterface } from '@/Types/Admin/Interfaces/PaginatedInterface';
import type { PropertyLocationEnum } from '@/Types/App/Enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    properties: PaginatedInterface<IndexPropertyInterface>;
    types: OptionInterface<PropertyTypeEnum>[];
    bathrooms: OptionInterface<number>[];
    bedrooms: OptionInterface<number>[];
    locations: OptionInterface<PropertyLocationEnum>[];
}>();
</script>
