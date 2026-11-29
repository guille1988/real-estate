<script setup lang="ts">
import Show from '@/components/admin/inquiries/Show.vue';
import type { ShowInquiryInterface } from '@/types/admin/interfaces/ShowInquiryInterface';

defineProps<{
    inquiry: ShowInquiryInterface;
}>();
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
    >
        <Show :inquiry="inquiry" />
    </div>
</template>
