<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <Show :amenity="amenity" />
        </div>
    </Layout>
</template>
<script setup lang="ts">
import Show from '@/components/admin/amenities/Show.vue';
import Layout from '@/components/admin/layout/Layout.vue';
import type { ShowAmenityInterface } from '@/types/admin/interfaces/ShowAmenityInterface';

defineProps<{
    amenity: ShowAmenityInterface;
}>();
</script>
