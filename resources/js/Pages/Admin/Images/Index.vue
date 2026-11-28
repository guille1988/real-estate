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
import Index from '@/Components/Admin/Images/Index.vue';
import Layout from '@/Components/Admin/Layout/Layout.vue';
import type { IndexImageInterface } from '@/Types/Admin/Interfaces/IndexImageInterface';
import type { PaginatedInterface } from '@/Types/Admin/Interfaces/PaginatedInterface';

defineProps<{
    images: PaginatedInterface<IndexImageInterface>;
}>();
</script>
