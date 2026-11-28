<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Show :contactMessage="contactMessage" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Show from '@/Components/Admin/ContactMessages/Show.vue';
import Layout from '@/Components/Admin/Layout/Layout.vue';
import type { ShowContactMessageInterface } from '@/Types/Admin/Interfaces/ShowContactMessageInterface';

defineProps<{
    contactMessage: ShowContactMessageInterface;
}>();
</script>
