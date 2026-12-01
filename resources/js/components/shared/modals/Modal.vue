<script setup lang="ts">
import { WhenMounted } from '@inertiajs/vue3';
import type { EmitFn } from 'vue';

import CloseModalIcon from '@/components/icons/CloseModalIcon.vue';
import { t } from '@/lib/translations';
import type { EmitInputFunctionType } from '@/types/app/types/EmitInputFunctionType';

defineProps({
    modelValue: {
        type: Boolean,
        required: true,
    },
});

const emit: EmitFn<'update:modelValue'[]> =
    defineEmits<EmitInputFunctionType>();

const closeModal = (): void => {
    emit('update:modelValue', false);
};
</script>

<template>
    <!--
        The server never renders the content of a Teleport into #modal, so the
        modal only exists in the browser: a closed one shows nothing anyway.
    -->
    <WhenMounted>
        <Teleport to="#modal">
            <Transition>
                <div
                    v-if="modelValue"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4"
                >
                    <div
                        class="fixed inset-0 bg-black opacity-75"
                        @click="closeModal"
                    ></div>

                    <div
                        class="relative max-h-[80vh] w-full max-w-5xl overflow-y-auto rounded-lg bg-canvas p-8 pt-14 text-ink shadow-xl"
                    >
                        <button
                            @click="closeModal"
                            class="absolute top-4 right-4 text-ink hover:text-purple-600 dark:hover:text-purple-400"
                            :aria-label="t('layout.modal.close')"
                        >
                            <CloseModalIcon />
                        </button>

                        <div>
                            <slot></slot>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>
    </WhenMounted>
</template>

<style scoped>
.v-enter-active,
.v-leave-active {
    transition: opacity 1s ease;
}

.v-enter-from,
.v-leave-to {
    opacity: 0;
}
</style>
