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
import Layout from '@/components/admin/layout/Layout.vue';
import Show from '@/components/admin/property-messages/Show.vue';
import type { ShowPropertyMessageInterface } from '@/types/admin/interfaces/ShowPropertyMessageInterface';

defineProps<{
    propertyMessage: ShowPropertyMessageInterface;
}>();
</script>
