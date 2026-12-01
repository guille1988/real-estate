<script setup lang="ts">
import type { TextAreaInputInterface } from '@/types/app/interfaces/TextAreaInputInterface';
import type { EmitInputFunctionType } from '@/types/app/types/EmitInputFunctionType';

defineProps<TextAreaInputInterface>();

const emit: EmitInputFunctionType = defineEmits<EmitInputFunctionType>();

const handleInput = (event: Event): void => {
    emit('update:modelValue', (event.target as HTMLTextAreaElement).value);
};
</script>

<template>
    <div>
        <label :for="id" class="mb-2 block text-sm">{{ label }}</label>
        <textarea
            :id="id"
            :value="modelValue"
            @input="handleInput($event)"
            :rows="rows"
            :placeholder="placeholder"
            class="w-full rounded border border-shade-700 bg-canvas/70 p-3 text-sm focus:border-purple-500 focus:outline-hidden"
        ></textarea>
    </div>
</template>
