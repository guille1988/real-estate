<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';

import ConfirmablePasswordController from '@/actions/Laravel/Fortify/Http/Controllers/ConfirmablePasswordController';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import type { PasswordConfirmationFormInterface } from '@/types/admin/interfaces/PasswordConfirmationFormInterface';

const form: InertiaForm<PasswordConfirmationFormInterface> =
    useForm<PasswordConfirmationFormInterface>({
        password: '',
    });

const submit = (): void => {
    form.post(ConfirmablePasswordController.store.url(), {
        onFinish: (): void => {
            form.reset();
        },
        onError: (): void => {
            clearErrorsLater(form);
        },
    });
};
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col items-center justify-center rounded-xl bg-canvas p-4 text-ink md:p-6"
    >
        <div class="w-full max-w-sm">
            <h1 class="text-base/7 font-semibold">
                {{ t('admin.confirm_password.title') }}
            </h1>
            <p class="mt-1 text-sm/6 text-shade-400">
                {{ t('admin.confirm_password.description') }}
            </p>

            <form @submit.prevent="submit()" class="mt-6 w-full space-y-6">
                <div class="flex flex-col">
                    <TextInput
                        id="password"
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
    </div>
</template>
