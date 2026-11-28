<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Index :amenities="amenities" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Index from '@/Components/Admin/Amenities/Index.vue';
import Layout from '@/Components/Admin/Layout/Layout.vue';
import type { IndexAmenityInterface } from '@/Types/Admin/Interfaces/IndexAmenityInterface';
import type { PaginatedInterface } from '@/Types/Admin/Interfaces/PaginatedInterface';

defineProps<{
    amenities: PaginatedInterface<IndexAmenityInterface>;
}>();
</script>
