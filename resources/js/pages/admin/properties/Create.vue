<template>
    <Layout>
        <Create :types="types" :locations="locations" />
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/admin/layout/Layout.vue';
import Create from '@/components/admin/properties/Create.vue';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
}>();
</script>
