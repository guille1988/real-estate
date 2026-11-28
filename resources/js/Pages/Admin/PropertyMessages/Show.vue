<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Show :propertyMessage="propertyMessage" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Show from '@/Components/Admin/PropertyMessages/Show.vue';
import type { ShowPropertyMessageInterface } from '@/Types/Admin/Interfaces/ShowPropertyMessageInterface';

defineProps<{
    propertyMessage: ShowPropertyMessageInterface;
}>();
</script>
