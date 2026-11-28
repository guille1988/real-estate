<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Show :inquiry="inquiry" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Show from '@/Components/Admin/Inquiries/Show.vue';
import Layout from '@/Components/Admin/Layout/Layout.vue';
import type { ShowInquiryInterface } from '@/Types/Admin/Interfaces/ShowInquiryInterface';

defineProps<{
    inquiry: ShowInquiryInterface;
}>();
</script>
