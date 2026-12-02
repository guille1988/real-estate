<script setup lang="ts">
import type { TextAreaInputInterface } from '@/types/app/interfaces/TextAreaInputInterface';

defineProps<TextAreaInputInterface>();

const value = defineModel<string>({ required: true });
</script>

<template>
    <div>
        <label :for="id" class="mb-2 block text-sm">{{ label }}</label>
        <textarea
            :id="id"
            v-model="value"
            :rows="rows"
            :placeholder="placeholder"
            class="w-full rounded border border-shade-700 bg-canvas/70 p-3 text-sm focus:border-purple-500 focus:outline-hidden"
        ></textarea>
    </div>
</template>
