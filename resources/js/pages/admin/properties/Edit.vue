<template>
    <Layout>
        <Edit :types="types" :locations="locations" :property="property" />
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/admin/layout/Layout.vue';
import Edit from '@/components/admin/properties/Edit.vue';
import type { EditPropertyInterface } from '@/types/admin/interfaces/EditPropertyInterface';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    property: EditPropertyInterface;
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
}>();
</script>
