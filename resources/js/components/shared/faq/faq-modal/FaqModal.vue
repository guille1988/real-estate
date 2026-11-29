<script setup lang="ts">
import type { ComputedRef, EmitFn } from 'vue';
import { computed } from 'vue';

import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import type { FaqInterface } from '@/types/app/interfaces/FaqInterface';
import type { EmitInputFunctionType } from '@/types/app/types/EmitInputFunctionType';

const { modelValue, card }: { modelValue: boolean; card: FaqInterface } =
    defineProps({
        modelValue: {
            type: Boolean,
            required: true,
        },
        card: {
            type: Object as () => FaqInterface,
            required: true,
        },
    });

const emit: EmitFn<'update:modelValue'[]> =
    defineEmits<EmitInputFunctionType>();

const isOpen: ComputedRef<boolean> = computed({
    get: (): boolean => modelValue,
    set: (value: boolean): void => emit('update:modelValue', value),
});
</script>

<template>
    <ContentModal v-model="isOpen" :title="card.title" :items="card.faqItems" />
</template>
