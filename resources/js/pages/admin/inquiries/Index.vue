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
import Index from '@/components/admin/inquiries/Index.vue';
import Layout from '@/components/admin/layout/Layout.vue';
import type { IndexInquiryInterface } from '@/types/admin/interfaces/IndexInquiryInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';

defineProps<{
    inquiries: PaginatedInterface<IndexInquiryInterface>;
}>();
</script>
