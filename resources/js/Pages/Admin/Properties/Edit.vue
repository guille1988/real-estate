<template>
    <Layout>
        <Edit :types="types" :locations="locations" :property="property" />
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Edit from '@/Components/Admin/Properties/Edit.vue';
import type { EditPropertyInterface } from '@/Types/Admin/Interfaces/EditPropertyInterface';
import type { PropertyLocationEnum } from '@/Types/App/Enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    property: EditPropertyInterface;
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
}>();
</script>
