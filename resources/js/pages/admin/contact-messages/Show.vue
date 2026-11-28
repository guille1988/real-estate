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
import Show from '@/components/admin/contact-messages/Show.vue';
import Layout from '@/components/admin/layout/Layout.vue';
import type { ShowContactMessageInterface } from '@/types/admin/interfaces/ShowContactMessageInterface';

defineProps<{
    contactMessage: ShowContactMessageInterface;
}>();
</script>
