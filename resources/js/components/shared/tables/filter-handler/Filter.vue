<script setup lang="ts">
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    label,
    options,
}: {
    label: string;
    options: OptionInterface<number | string>[];
} = defineProps<{
    label: string;
    options: OptionInterface<number | string>[];
}>();

// A filter nobody picked yet has no value, and shows the empty option.
const selected = defineModel<boolean | number | string | undefined>();

const onChange = (event: Event): void => {
    const target = event.target as HTMLSelectElement;
    const value = target.value;

    const match = options.find(
        (option: OptionInterface<number | string>): boolean =>
            String(option.value) === value,
    );

    selected.value = match ? match.value : value;
};
</script>

<template>
    <div>
        <label class="block text-xs text-shade-400">{{ label }}</label>
        <select
            class="mt-1 w-full rounded-md border border-ink/10 bg-shade-900/60 px-2 py-1.5 text-sm text-ink placeholder-shade-500 focus:border-purple-500 focus:ring-purple-500 focus:outline-hidden"
            :value="selected ?? ''"
            @change="onChange"
        >
            <option value="">-</option>
            <option
                v-for="option in options"
                :key="option.label"
                :value="option.value"
            >
                {{ option.label }}
            </option>
        </select>
    </div>
</template>
