<template>
    <ContentModal v-model="isOpen" :title="card.title" :items="card.faqItems" />
</template>

<script setup lang="ts">
import type { ComputedRef, EmitFn } from 'vue';
import { computed } from 'vue';

import ContentModal from '@/Components/Shared/Modals/ContentModal/ContentModal.vue';
import type { FaqInterface } from '@/Types/App/Interfaces/FaqInterface';
import type { EmitInputFunctionType } from '@/Types/App/Types/EmitInputFunctionType';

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
