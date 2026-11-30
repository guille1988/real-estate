<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { Link, useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';

import LoginController from '@/actions/App/Http/Controllers/Admin/LoginController';
import TwoFactorAuthenticatedSessionController from '@/actions/Laravel/Fortify/Http/Controllers/TwoFactorAuthenticatedSessionController';
import RealEstateIcon from '@/components/icons/RealEstateIcon.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import type { TwoFactorChallengeFormInterface } from '@/types/admin/interfaces/TwoFactorChallengeFormInterface';

const usesRecoveryCode: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<TwoFactorChallengeFormInterface> =
    useForm<TwoFactorChallengeFormInterface>({
        code: '',
        recoveryCode: '',
    });

// Fortify reads the code or the recovery code, so only the one the person is typing is sent.
const toggleRecoveryCode = (): void => {
    usesRecoveryCode.value = !usesRecoveryCode.value;
    form.reset();
    form.clearErrors();
};

const submit = (): void => {
    form.transform(
        (
            data: TwoFactorChallengeFormInterface,
        ): Partial<TwoFactorChallengeFormInterface> =>
            usesRecoveryCode.value
                ? { recoveryCode: data.recoveryCode }
                : { code: data.code },
    ).post(TwoFactorAuthenticatedSessionController.store.url(), {
        onError: (): void => {
            clearErrorsLater(form);
        },
    });
};
</script>

<template>
    <div
        class="flex min-h-screen w-full flex-col items-center justify-center bg-black px-6 pb-64 lg:px-8"
    >
        <div class="text-white sm:mx-auto sm:w-full sm:max-w-sm">
            <div class="flex justify-center">
                <RealEstateIcon :height="64" :width="64" />
            </div>
            <h1 class="mt-6 text-center text-lg font-semibold">
                Two-factor authentication
            </h1>
            <p class="mt-2 text-center text-sm text-gray-400">
                <template v-if="usesRecoveryCode">
                    Enter one of the recovery codes you saved when you turned it
                    on.
                </template>
                <template v-else>
                    Enter the 6-digit code from your authenticator app.
                </template>
            </p>
        </div>

        <div class="mt-10 text-white sm:mx-auto sm:w-full sm:max-w-sm">
            <form @submit.prevent="submit()" class="w-full space-y-6">
                <div v-if="usesRecoveryCode" class="flex flex-col">
                    <TextInput
                        id="recoveryCode"
                        label="Recovery code"
                        v-model="form.recoveryCode"
                        type="text"
                        placeholder="Enter a recovery code"
                    />
                    <div
                        v-if="form.errors.recoveryCode"
                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                    >
                        {{ form.errors.recoveryCode }}
                    </div>
                </div>

                <div v-else class="flex flex-col">
                    <label for="code" class="mb-2 block text-sm">Code</label>
                    <input
                        id="code"
                        v-model="form.code"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="6"
                        placeholder="123456"
                        class="w-full rounded border border-gray-700 bg-black/70 p-3 text-center font-mono text-lg tracking-[0.5em] focus:border-purple-500 focus:outline-hidden"
                    />
                    <div
                        v-if="form.errors.code"
                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                    >
                        {{ form.errors.code }}
                    </div>
                </div>

                <div
                    v-if="form.errors.email"
                    class="text-center text-sm text-red-500 dark:text-red-400"
                >
                    {{ form.errors.email }}
                </div>

                <div>
                    <button
                        type="submit"
                        class="flex w-full justify-center rounded-md bg-purple-700 px-3 py-2 text-sm font-semibold text-white hover:bg-purple-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                        :disabled="form.processing"
                        :class="{
                            'cursor-not-allowed opacity-50': form.processing,
                        }"
                    >
                        <span v-if="!form.processing">Verify</span>
                        <span v-else>Verifying...</span>
                    </button>
                </div>
            </form>

            <div class="mt-6 flex flex-col items-center gap-3 text-sm">
                <button
                    type="button"
                    class="text-purple-400 hover:text-purple-300"
                    @click="toggleRecoveryCode()"
                >
                    <template v-if="usesRecoveryCode">
                        Use the code of your app instead
                    </template>
                    <template v-else>Use a recovery code instead</template>
                </button>
                <Link
                    :href="LoginController.create.url()"
                    class="text-gray-400 hover:text-white"
                >
                    Back to sign in
                </Link>
            </div>
        </div>
    </div>
</template>
