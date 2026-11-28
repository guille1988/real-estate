<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Index :inquiries="inquiries" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Index from '@/Components/Admin/Inquiries/Index.vue';
import Layout from '@/Components/Admin/Layout/Layout.vue';
import type { IndexInquiryInterface } from '@/Types/Admin/Interfaces/IndexInquiryInterface';
import type { PaginatedInterface } from '@/Types/Admin/Interfaces/PaginatedInterface';

defineProps<{
    inquiries: PaginatedInterface<IndexInquiryInterface>;
}>();
</script>
