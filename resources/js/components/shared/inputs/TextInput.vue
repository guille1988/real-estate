<script setup lang="ts">
import type { ComputedRef } from 'vue';
import { computed, ref } from 'vue';

import PasswordIcon from '@/components/icons/PasswordIcon.vue';
import { t } from '@/lib/translations';
import type { TextInputInterface } from '@/types/app/interfaces/TextInputInterface';

const {
    id,
    label,
    type,
    placeholder,
}: {
    id: string;
    label: string;
    type: string;
    placeholder: string;
} = defineProps<TextInputInterface>();

const value = defineModel<string>({ required: true });

const showPassword = ref<boolean>(false);
const getLabel: ComputedRef<string> = computed((): string =>
    showPassword.value
        ? t('shared.inputs.hide_password')
        : t('shared.inputs.show_password'),
);
const isPassword: ComputedRef<boolean> = computed<boolean>(
    (): boolean => type === 'password',
);
const currentType: ComputedRef<string> = computed<string>((): string =>
    isPassword.value && showPassword.value ? 'text' : type,
);

const togglePasswordVisibility = (): void => {
    if (!isPassword.value) {
        return;
    }
    showPassword.value = !showPassword.value;
};
</script>

<template>
    <div>
        <label :for="id" class="mb-2 block text-sm">{{ label }}</label>
        <div class="relative">
            <input
                :id="id"
                v-model="value"
                :type="currentType"
                :placeholder="placeholder"
                :class="[
                    'w-full rounded border border-shade-700 bg-canvas/70 p-3 text-sm focus:border-purple-500 focus:outline-hidden',
                    isPassword ? 'pr-10' : '',
                ]"
            />

            <button
                v-if="isPassword"
                type="button"
                class="absolute top-1/2 right-2 -translate-y-1/2 text-shade-400 hover:text-shade-200 focus:outline-hidden"
                :aria-label="getLabel"
                :title="getLabel"
                @click="togglePasswordVisibility"
            >
                <PasswordIcon :show-password="showPassword" />
            </button>
        </div>
    </div>
</template>
