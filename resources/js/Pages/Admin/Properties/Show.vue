<template>
    <Layout>
        <Show :property="property" />
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Show from '@/Components/Admin/Properties/Show.vue';
import type { ShowPropertyInterface } from '@/Types/Admin/Interfaces/ShowPropertyInterface';

defineProps<{
    property: ShowPropertyInterface;
}>();
</script>
