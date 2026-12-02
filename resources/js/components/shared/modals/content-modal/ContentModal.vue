<script setup lang="ts">
import ContentModalItem from '@/components/shared/modals/content-modal/ContentModalItem.vue';
import Modal from '@/components/shared/modals/Modal.vue';
import type { ContentModalItemInterface } from '@/types/app/interfaces/ContentModalItemInterface';

// A modal that only shows text: a title and its sections, each one with a subtitle and its paragraphs.
const {
    title,
    items,
}: {
    title: string;
    items: ContentModalItemInterface[];
} = defineProps<{
    title: string;
    items: ContentModalItemInterface[];
}>();

const isOpen = defineModel<boolean>({ required: true });
</script>

<template>
    <Modal v-model="isOpen">
        <div class="space-y-4 text-shade-300">
            <h2
                class="mb-8 text-3xl font-bold text-purple-600 dark:text-purple-500"
            >
                {{ title }}
            </h2>

            <ContentModalItem
                v-for="(item, index) in items"
                :key="index"
                :item="item"
            />
        </div>
    </Modal>
</template>
