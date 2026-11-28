<template>
    <Layout>
        <Create :types="types" :locations="locations" />
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Create from '@/Components/Admin/Properties/Create.vue';
import type { PropertyLocationEnum } from '@/Types/App/Enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
}>();
</script>
