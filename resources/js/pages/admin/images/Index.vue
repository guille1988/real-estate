<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Index :images="images" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Index from '@/components/admin/images/Index.vue';
import Layout from '@/components/admin/layout/Layout.vue';
import type { IndexImageInterface } from '@/types/admin/interfaces/IndexImageInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';

defineProps<{
    images: PaginatedInterface<IndexImageInterface>;
}>();
</script>
