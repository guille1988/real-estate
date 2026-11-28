<template>
    <div>
        <label :for="id" class="mb-2 block text-sm">{{ label }}</label>
        <textarea
            :id="id"
            :value="modelValue"
            @input="handleInput($event)"
            :rows="rows"
            :placeholder="placeholder"
            class="w-full rounded border border-gray-700 bg-black/70 p-3 text-sm focus:border-purple-500 focus:outline-hidden"
        ></textarea>
    </div>
</template>

<script setup lang="ts">
import type { TextAreaInputInterface } from '@/Types/App/Interfaces/TextAreaInputInterface';
import type { EmitInputFunctionType } from '@/Types/App/Types/EmitInputFunctionType';

defineProps<TextAreaInputInterface>();

const emit: EmitInputFunctionType = defineEmits<EmitInputFunctionType>();

const handleInput = (event: Event): void => {
    emit('update:modelValue', (event.target as HTMLTextAreaElement).value);
};
</script>
