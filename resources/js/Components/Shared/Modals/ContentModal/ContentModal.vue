<template>
    <Modal v-model="isOpen">
        <div class="space-y-4 text-gray-300">
            <h2 class="mb-8 text-3xl font-bold text-purple-500">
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

<script setup lang="ts">
import type { ComputedRef, EmitFn } from 'vue';
import { computed } from 'vue';

import ContentModalItem from '@/Components/Shared/Modals/ContentModal/ContentModalItem.vue';
import Modal from '@/Components/Shared/Modals/Modal.vue';
import type { ContentModalItemInterface } from '@/Types/App/Interfaces/ContentModalItemInterface';
import type { EmitInputFunctionType } from '@/Types/App/Types/EmitInputFunctionType';

// A modal that only shows text: a title and its sections, each one with a subtitle and its paragraphs.
const {
    modelValue,
    title,
    items,
}: {
    modelValue: boolean;
    title: string;
    items: ContentModalItemInterface[];
} = defineProps<{
    modelValue: boolean;
    title: string;
    items: ContentModalItemInterface[];
}>();

const emit: EmitFn<'update:modelValue'[]> =
    defineEmits<EmitInputFunctionType>();

const isOpen: ComputedRef<boolean> = computed({
    get: (): boolean => modelValue,
    set: (value: boolean): void => emit('update:modelValue', value),
});
</script>
