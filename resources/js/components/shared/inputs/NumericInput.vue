<script setup lang="ts">
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import type { NumericInputInterface } from '@/types/app/interfaces/NumericInputInterface';
import type { EmitNumericInputType } from '@/types/app/types/EmitNumericInputType';

const {
    id,
    label,
    modelValue,
    placeholder,
    acceptNegativeNumbers = true,
}: NumericInputInterface = defineProps<NumericInputInterface>();

const emit: EmitNumericInputType = defineEmits<EmitNumericInputType>();

const minValue: ComputedRef<number | undefined> = computed(
    (): number | undefined => {
        return acceptNegativeNumbers ? undefined : 0;
    },
);

/*
 * The field sends a number, or null while it is empty, so the form keeps the
 * type it declares instead of the text the browser holds.
 */
const handleInput = (event: Event): void => {
    const input = event.target as HTMLInputElement;
    const rawValue: string = input.value;

    if (rawValue === '') {
        emit('update:modelValue', null);

        return;
    }

    const parsed: number = Number(rawValue);

    if (Number.isNaN(parsed)) {
        emit('update:modelValue', null);
        input.value = '';

        return;
    }

    if (acceptNegativeNumbers || parsed >= 0) {
        emit('update:modelValue', parsed);

        return;
    }

    input.value = '0';
    emit('update:modelValue', 0);
};
</script>

<template>
    <div>
        <label :for="id" class="mb-2 block text-sm">{{ label }}</label>
        <div class="relative">
            <input
                :id="id"
                :value="modelValue"
                @input="handleInput($event)"
                type="number"
                :min="minValue"
                :placeholder="placeholder"
                :class="[
                    'w-full rounded border border-shade-700 bg-canvas/70 p-3 text-sm focus:border-purple-500 focus:outline-hidden',
                ]"
            />
        </div>
    </div>
</template>
