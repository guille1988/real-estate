<script setup lang="ts">
import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import type { FaqInterface } from '@/types/app/interfaces/FaqInterface';

const { card }: { card: FaqInterface } = defineProps<{ card: FaqInterface }>();

const isOpen = defineModel<boolean>({ required: true });
</script>

<template>
    <ContentModal v-model="isOpen" :title="card.title" :items="card.items" />
</template>
