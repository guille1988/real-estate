<script setup lang="ts">
import type { ComputedRef, EmitFn } from 'vue';
import { computed } from 'vue';

import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import { content } from '@/lib/translations';
import type { EmitInputFunctionType } from '@/types/app/types/EmitInputFunctionType';

const { modelValue }: { modelValue: boolean } = defineProps({
    modelValue: {
        type: Boolean,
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
    <ContentModal
        v-model="isOpen"
        :title="content('modals').property_management.title"
        :items="content('modals').property_management.items"
    />
</template>
