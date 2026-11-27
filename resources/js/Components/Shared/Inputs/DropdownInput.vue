<template>
    <div>
        <label :for="id" class="mb-2 block text-sm">{{ label }}</label>
        <div class="relative">
            <select
                :id="id"
                :value="getDisplayValue()"
                @input="handleInput($event)"
                class="w-full appearance-none rounded border border-gray-700 bg-black/70 p-3 text-sm focus:border-purple-500 focus:outline-none"
            >
                <option value="" disabled selected>{{ placeholder }}</option>
                <option
                    v-for="option in options"
                    :key="`${id}-option-${option.value}`"
                    :value="option.value"
                >
                    {{ option.label }}
                </option>
            </select>
        </div>
    </div>
</template>

<script setup lang="ts">
import { DropdownInputInterface } from '@/Types/App/Interfaces/DropdownInputInterface';
import { DropdownInputOptionsInterface } from '@/Types/App/Interfaces/DropdownInputOptionsInterface';
import { EmitDropdownInputType } from '@/Types/App/Types/EmitDropdownInputType';

const dropdown: DropdownInputInterface = defineProps<DropdownInputInterface>();

const emit: EmitDropdownInputType = defineEmits<EmitDropdownInputType>();

const getDisplayValue = (): string => {
    return dropdown.modelValue === null || dropdown.modelValue === undefined
        ? ''
        : dropdown.modelValue.toString();
};

/*
 * The browser gives the chosen option back as text; the option itself keeps
 * its value with its type, so a number goes to the form as a number.
 */
const handleInput = (event: Event): void => {
    const value: string = (event.target as HTMLSelectElement).value;

    const option: DropdownInputOptionsInterface | undefined =
        dropdown.options.find(
            (option: DropdownInputOptionsInterface): boolean =>
                String(option.value) === value,
        );

    emit('update:modelValue', option ? option.value : null);
};
</script>
