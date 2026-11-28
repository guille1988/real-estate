<template>
    <Layout>
        <Show :property="property" />
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/components/admin/layout/Layout.vue';
import Show from '@/components/admin/properties/Show.vue';
import type { ShowPropertyInterface } from '@/types/admin/interfaces/ShowPropertyInterface';

defineProps<{
    property: ShowPropertyInterface;
}>();
</script>
