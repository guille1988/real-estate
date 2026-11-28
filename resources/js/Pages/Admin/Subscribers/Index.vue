<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Index :subscribers="subscribers" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Layout from '@/Components/Admin/Layout/Layout.vue';
import Index from '@/Components/Admin/Subscribers/Index.vue';
import type { IndexSubscriberInterface } from '@/Types/Admin/Interfaces/IndexSubscriberInterface';
import type { PaginatedInterface } from '@/Types/Admin/Interfaces/PaginatedInterface';

defineProps<{
    subscribers: PaginatedInterface<IndexSubscriberInterface>;
}>();
</script>
