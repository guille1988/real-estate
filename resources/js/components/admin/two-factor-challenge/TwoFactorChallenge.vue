<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { Link, useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';

import LoginController from '@/actions/App/Http/Controllers/Admin/LoginController';
import AppearanceController from '@/actions/App/Http/Controllers/AppearanceController';
import TwoFactorAuthenticatedSessionController from '@/actions/Laravel/Fortify/Http/Controllers/TwoFactorAuthenticatedSessionController';
import RealEstateIcon from '@/components/icons/RealEstateIcon.vue';
import AppearanceSwitcher from '@/components/shared/appearance/AppearanceSwitcher.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import LocaleSwitcher from '@/components/shared/locale/LocaleSwitcher.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import { update } from '@/routes/locale';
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
        class="relative flex min-h-screen w-full flex-col items-center justify-center bg-canvas px-6 pb-64 lg:px-8"
    >
        <!-- Nobody has signed in yet, so the choice is the visitor's, kept like the one of the public site. -->
        <div class="absolute top-4 right-4 flex items-center gap-x-1">
            <AppearanceSwitcher :url="AppearanceController.update.url()" />
            <LocaleSwitcher :url="update.url()" />
        </div>

        <div class="text-ink sm:mx-auto sm:w-full sm:max-w-sm">
            <div class="flex justify-center">
                <RealEstateIcon :height="64" :width="64" />
            </div>
            <h1 class="mt-6 text-center text-lg font-semibold">
                {{ t('admin.two_factor_challenge.title') }}
            </h1>
            <p class="mt-2 text-center text-sm text-shade-400">
                <template v-if="usesRecoveryCode">
                    {{ t('admin.two_factor_challenge.recovery_description') }}
                </template>
                <template v-else>
                    {{ t('admin.two_factor_challenge.code_description') }}
                </template>
            </p>
        </div>

        <div class="mt-10 text-ink sm:mx-auto sm:w-full sm:max-w-sm">
            <form @submit.prevent="submit()" class="w-full space-y-6">
                <div v-if="usesRecoveryCode" class="flex flex-col">
                    <TextInput
                        id="recoveryCode"
                        :label="t('admin.two_factor_challenge.recovery_code')"
                        v-model="form.recoveryCode"
                        type="text"
                        :placeholder="
                            t(
                                'admin.two_factor_challenge.recovery_code_placeholder',
                            )
                        "
                    />
                    <div
                        v-if="form.errors.recoveryCode"
                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                    >
                        {{ form.errors.recoveryCode }}
                    </div>
                </div>

                <div v-else class="flex flex-col">
                    <label for="code" class="mb-2 block text-sm">{{
                        t('admin.two_factor_challenge.code')
                    }}</label>
                    <input
                        id="code"
                        v-model="form.code"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="6"
                        placeholder="123456"
                        class="w-full rounded border border-shade-700 bg-canvas/70 p-3 text-center font-mono text-lg tracking-[0.5em] focus:border-purple-500 focus:outline-hidden"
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
                        <span v-if="!form.processing">{{
                            t('admin.two_factor_challenge.verify')
                        }}</span>
                        <span v-else>{{
                            t('admin.two_factor_challenge.verifying')
                        }}</span>
                    </button>
                </div>
            </form>

            <div class="mt-6 flex flex-col items-center gap-3 text-sm">
                <button
                    type="button"
                    class="text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300"
                    @click="toggleRecoveryCode()"
                >
                    <template v-if="usesRecoveryCode">
                        {{ t('admin.two_factor_challenge.use_app_code') }}
                    </template>
                    <template v-else>{{
                        t('admin.two_factor_challenge.use_recovery_code')
                    }}</template>
                </button>
                <Link
                    :href="LoginController.create.url()"
                    class="text-shade-400 hover:text-ink"
                >
                    {{ t('admin.two_factor_challenge.back') }}
                </Link>
            </div>
        </div>
    </div>
</template>
