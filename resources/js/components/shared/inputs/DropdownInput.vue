<script setup lang="ts">
import type { DropdownInputInterface } from '@/types/app/interfaces/DropdownInputInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const dropdown: DropdownInputInterface = defineProps<DropdownInputInterface>();

const selected = defineModel<number | string | null>({ required: true });

const getDisplayValue = (): string => {
    return selected.value === null ? '' : selected.value.toString();
};

/*
 * The browser gives the chosen option back as text; the option itself keeps
 * its value with its type, so a number goes to the form as a number.
 */
const handleInput = (event: Event): void => {
    const value: string = (event.target as HTMLSelectElement).value;

    const option: OptionInterface<number | string> | undefined =
        dropdown.options.find(
            (option: OptionInterface<number | string>): boolean =>
                String(option.value) === value,
        );

    selected.value = option ? option.value : null;
};
</script>

<template>
    <div>
        <label :for="id" class="mb-2 block text-sm">{{ label }}</label>
        <div class="relative">
            <select
                :id="id"
                :value="getDisplayValue()"
                @input="handleInput($event)"
                class="w-full appearance-none rounded border border-shade-700 bg-canvas/70 p-3 text-sm focus:border-purple-500 focus:outline-hidden"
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
