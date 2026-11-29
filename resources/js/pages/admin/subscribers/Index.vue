<script setup lang="ts">
import Index from '@/components/admin/subscribers/Index.vue';
import type { IndexSubscriberInterface } from '@/types/admin/interfaces/IndexSubscriberInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';

defineProps<{
    subscribers: PaginatedInterface<IndexSubscriberInterface>;
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
    >
        <Index :subscribers="subscribers" />
    </div>
</template>
