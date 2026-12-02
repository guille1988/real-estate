<script setup lang="ts">
import type { CheckboxInputInterface } from '@/types/app/interfaces/CheckboxInputInterface';

const {
    id,
    label,
    textClass,
    icon = false,
} = defineProps<CheckboxInputInterface>();

const checked = defineModel<boolean>({ required: true });
</script>

<template>
    <div>
        <label v-if="!icon" class="flex items-center">
            <input
                :id="id"
                type="checkbox"
                v-model="checked"
                class="mr-2 h-4 w-4 accent-purple-600"
            />
            <span class="text-sm" :class="textClass">{{ label }}</span>
        </label>

        <label
            v-else
            class="ml-2 flex cursor-pointer items-center gap-2 select-none"
        >
            <input
                :id="id"
                type="checkbox"
                v-model="checked"
                class="peer sr-only"
            />
            <span
                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200 peer-focus:ring-2 peer-focus:ring-purple-400 peer-focus:outline-hidden"
                :class="checked ? 'bg-purple-600' : 'bg-shade-600'"
                aria-hidden="true"
            >
                <span
                    class="absolute left-1 h-4 w-4 rounded-full bg-white transition-transform duration-200"
                    :class="checked ? 'translate-x-5' : 'translate-x-0'"
                ></span>
            </span>
            <span :class="textClass">{{ label }}</span>
        </label>
    </div>
</template>
