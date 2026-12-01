<script setup lang="ts">
import { useHttp } from '@inertiajs/vue3';

import ConfirmablePasswordController from '@/actions/Laravel/Fortify/Http/Controllers/ConfirmablePasswordController';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import Modal from '@/components/shared/modals/Modal.vue';
import { t } from '@/lib/translations';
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
            <h2 class="text-base/7 font-semibold">
                {{ t('admin.confirm_password.title') }}
            </h2>
            <p class="mt-1 text-sm/6 text-shade-400">
                {{ t('admin.two_factor.password_description') }}
            </p>

            <form @submit.prevent="submit()" class="mt-6 space-y-6">
                <div class="flex flex-col">
                    <TextInput
                        id="confirmPassword"
                        :label="t('admin.auth.password')"
                        v-model="form.password"
                        type="password"
                        :placeholder="t('admin.auth.password_placeholder')"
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
                    <span v-if="!form.processing">{{
                        t('admin.auth.confirm')
                    }}</span>
                    <span v-else>{{ t('admin.auth.confirming') }}</span>
                </button>
            </form>
        </div>
    </Modal>
</template>
