<template>
    <Layout>
        <Create :types="types" :locations="locations" />
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Create from '@/Components/Admin/Properties/Create.vue';
import { PropertyLocationEnum } from '@/Types/App/Enums/PropertyLocationEnum';
import { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';
import { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

defineProps<{
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
}>();
</script>
