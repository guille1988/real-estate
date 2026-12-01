<script setup lang="ts">
import {
    type Component,
    onMounted,
    onUnmounted,
    type Ref,
    ref,
    watch,
} from 'vue';

import ChevronIcon from '@/components/icons/ChevronIcon.vue';
import { iconComponent } from '@/lib/icon';
import { t } from '@/lib/translations';
import { ChevronDirectionEnum } from '@/types/app/enums/ChevronDirectionEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';
import type { SearchFilterCardInterface } from '@/types/app/interfaces/SearchFilterCardInterface';
import type { EmitSearchFilterEventsType } from '@/types/app/types/EmitSearchFilterEventsType';
import type { EmitSearchFilterFunctionType } from '@/types/app/types/EmitSearchFilterFunctionType';

const {
    card,
    selectedValue,
}: {
    card: SearchFilterCardInterface;
    selectedValue?: string | boolean | null | undefined;
} = defineProps<{
    card: SearchFilterCardInterface;
    selectedValue?: string | boolean | null;
}>();

const isOpen: Ref<boolean> = ref<boolean>(false);
const selectedOption: Ref<OptionInterface<number[] | string | boolean> | null> =
    ref<OptionInterface<number[] | string | boolean> | null>(null);

const emit: EmitSearchFilterFunctionType =
    defineEmits<EmitSearchFilterEventsType>();

const icon: Component = iconComponent(card.icon);

const syncSelectedFromValue = (
    value: string | boolean | null | undefined,
): void => {
    if (value === undefined) return;
    selectedOption.value =
        card.options?.find(
            (option: OptionInterface<number[] | string | boolean>): boolean =>
                option.value === value,
        ) || null;
};

const toggleDropdown = (): void => {
    isOpen.value = !isOpen.value;
};

const selectOption = (
    option: OptionInterface<number[] | string | boolean>,
): void => {
    const alreadySelected = !!isOptionSelected(option);
    selectedOption.value = alreadySelected ? null : option;
    isOpen.value = false;
    emit('optionSelected', card.id, alreadySelected ? null : option);
};

const dropdownRef: Ref<HTMLElement | null> = ref<HTMLElement | null>(null);

const shouldCloseDropdown = (event: MouseEvent): boolean | null => {
    return (
        dropdownRef.value &&
        isOpen.value &&
        !dropdownRef.value.contains(event.target as Node)
    );
};

const handleClickOutside = (event: MouseEvent): void => {
    if (shouldCloseDropdown(event)) {
        isOpen.value = false;
    }
};

const isOpenDropdown = (): boolean => {
    return isOpen.value && card.options && card.options.length > 0;
};

const isOptionSelected = (
    option: OptionInterface<number[] | string | boolean>,
): boolean | null => {
    return selectedOption.value && selectedOption.value.value === option.value;
};

watch(
    (): string | boolean | null | undefined => selectedValue,
    (selectedValue: string | boolean | null | undefined): void => {
        syncSelectedFromValue(selectedValue ?? null);
    },
    { immediate: true },
);

onMounted((): void => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted((): void => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <div class="relative" ref="dropdownRef">
        <button
            @click="toggleDropdown"
            class="flex w-full items-center justify-between rounded-lg bg-shade-900 px-4 py-3 text-left hover:bg-shade-800 dark:bg-[#111] dark:hover:bg-[#1a1a1a]"
            :class="{ 'bg-shade-800 dark:bg-[#1a1a1a]': isOpen }"
        >
            <div class="flex min-w-0 grow items-center gap-2">
                <component :is="icon" class="h-6 w-6 shrink-0 text-shade-500" />
                <span class="shrink-0 whitespace-nowrap text-shade-400">{{
                    t(card.label)
                }}</span>
                <span
                    v-if="selectedOption"
                    class="ml-2 max-w-full min-w-0 grow overflow-hidden pr-2 text-ellipsis whitespace-nowrap text-purple-600 dark:text-purple-500"
                    >: {{ selectedOption.label }}</span
                >
            </div>
            <ChevronIcon
                :class="{ 'rotate-180': isOpen }"
                class="h-5 w-5 shrink-0 text-shade-500"
                :direction="ChevronDirectionEnum.Down"
            />
        </button>

        <div
            v-if="isOpenDropdown()"
            class="absolute right-0 left-0 z-10 mt-1 max-h-60 overflow-auto rounded-lg border border-shade-800 bg-shade-900 shadow-lg dark:bg-[#111]"
        >
            <ul class="py-1">
                <li
                    v-for="(option, key) in card.options"
                    :key="key"
                    @click="selectOption(option)"
                    class="flex cursor-pointer items-center px-4 py-2 text-shade-400 transition-colors duration-150 hover:bg-shade-800 hover:text-purple-500 dark:hover:bg-[#1a1a1a]"
                    :class="{
                        'bg-shade-800 text-purple-500 dark:bg-[#1a1a1a]':
                            isOptionSelected(option),
                    }"
                >
                    <span
                        class="mr-2 h-1 w-1 rounded-full bg-purple-500"
                        v-if="isOptionSelected(option)"
                    ></span>
                    {{ option.label }}
                </li>
            </ul>
        </div>
    </div>
</template>
