<script setup lang="ts">
import { useHttp } from '@inertiajs/vue3';

import ConfirmablePasswordController from '@/actions/Laravel/Fortify/Http/Controllers/ConfirmablePasswordController';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import Modal from '@/components/shared/modals/Modal.vue';
import type { PasswordConfirmationFormInterface } from '@/types/admin/interfaces/PasswordConfirmationFormInterface';

const isOpen = defineModel<boolean>({ required: true });

const emit = defineEmits<{ confirmed: [] }>();

const form = useHttp<PasswordConfirmationFormInterface>({ password: '' });

const submit = (): void => {
    void form.post(ConfirmablePasswordController.store.url(), {
        onSuccess: (): void => {
            form.reset();
            isOpen.value = false;
            emit('confirmed');
        },
        onFinish: (): void => {
            form.reset();
        },
    });
};
</script>

<template>
    <Modal v-model="isOpen">
        <div class="mx-auto w-full max-w-sm">
            <h2 class="text-base/7 font-semibold">Confirm your password</h2>
            <p class="mt-1 text-sm/6 text-gray-400">
                The second step of the login is changed only after your
                password.
            </p>

            <form @submit.prevent="submit()" class="mt-6 space-y-6">
                <div class="flex flex-col">
                    <TextInput
                        id="confirmPassword"
                        label="Password"
                        v-model="form.password"
                        type="password"
                        placeholder="Enter your password"
                    />
                    <div
                        v-if="form.errors.password"
                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                    >
                        {{ form.errors.password }}
                    </div>
                </div>

                <div
                    v-if="form.errors.email"
                    class="text-center text-sm text-red-500 dark:text-red-400"
                >
                    {{ form.errors.email }}
                </div>

                <button
                    type="submit"
                    class="flex w-full justify-center rounded-md bg-purple-700 px-3 py-2 text-sm font-semibold text-white hover:bg-purple-600"
                    :disabled="form.processing"
                    :class="{
                        'cursor-not-allowed opacity-50': form.processing,
                    }"
                >
                    <span v-if="!form.processing">Confirm</span>
                    <span v-else>Confirming...</span>
                </button>
            </form>
        </div>
    </Modal>
</template>
