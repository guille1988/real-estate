<script setup lang="ts">
import Index from '@/components/admin/amenities/Index.vue';
import type { IndexAmenityInterface } from '@/types/admin/interfaces/IndexAmenityInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';

defineProps<{
    amenities: PaginatedInterface<IndexAmenityInterface>;
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
    >
        <Index :amenities="amenities" />
    </div>
</template>
