<script setup lang="ts">
import { Switch } from '@headlessui/vue';
import type { InertiaForm } from '@inertiajs/vue3';
import { router, useForm, useHttp } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

import ConfirmedPasswordStatusController from '@/actions/Laravel/Fortify/Http/Controllers/ConfirmedPasswordStatusController';
import ConfirmedTwoFactorAuthenticationController from '@/actions/Laravel/Fortify/Http/Controllers/ConfirmedTwoFactorAuthenticationController';
import RecoveryCodeController from '@/actions/Laravel/Fortify/Http/Controllers/RecoveryCodeController';
import TwoFactorAuthenticationController from '@/actions/Laravel/Fortify/Http/Controllers/TwoFactorAuthenticationController';
import TwoFactorQrCodeController from '@/actions/Laravel/Fortify/Http/Controllers/TwoFactorQrCodeController';
import TwoFactorSecretKeyController from '@/actions/Laravel/Fortify/Http/Controllers/TwoFactorSecretKeyController';
import PasswordConfirmationModal from '@/components/admin/profile/PasswordConfirmationModal.vue';
import Modal from '@/components/shared/modals/Modal.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import type { PasswordConfirmationStatusInterface } from '@/types/admin/interfaces/PasswordConfirmationStatusInterface';
import type { TwoFactorConfirmationFormInterface } from '@/types/admin/interfaces/TwoFactorConfirmationFormInterface';
import type { TwoFactorQrCodeInterface } from '@/types/admin/interfaces/TwoFactorQrCodeInterface';
import type { TwoFactorSecretKeyInterface } from '@/types/admin/interfaces/TwoFactorSecretKeyInterface';

const { enabled }: { enabled: boolean } = defineProps<{ enabled: boolean }>();

const isConfirmingPassword: Ref<boolean> = ref<boolean>(false);
const isSettingUp: Ref<boolean> = ref<boolean>(false);
const isShowingRecoveryCodes: Ref<boolean> = ref<boolean>(false);

const qrCode: Ref<string> = ref<string>('');
const secretKey: Ref<string> = ref<string>('');
const recoveryCodes: Ref<string[]> = ref<string[]>([]);

const passwordStatus = useHttp<
    Record<string, never>,
    PasswordConfirmationStatusInterface
>({});
const qrCodeRequest = useHttp<Record<string, never>, TwoFactorQrCodeInterface>(
    {},
);
const secretKeyRequest = useHttp<
    Record<string, never>,
    TwoFactorSecretKeyInterface
>({});
const recoveryCodesRequest = useHttp<Record<string, never>, string[]>({});

const confirmation: InertiaForm<TwoFactorConfirmationFormInterface> =
    useForm<TwoFactorConfirmationFormInterface>({ code: '' });

// What the person asked for, kept while the password is confirmed first.
let actionAfterPassword: (() => void) | null = null;

const afterPassword = async (action: () => void): Promise<void> => {
    const status = await passwordStatus.get(
        ConfirmedPasswordStatusController.show.url(),
    );

    if (status.confirmed) {
        action();

        return;
    }

    actionAfterPassword = action;
    isConfirmingPassword.value = true;
};

const runActionAfterPassword = (): void => {
    actionAfterPassword?.();
    actionAfterPassword = null;
};

const loadRecoveryCodes = async (): Promise<void> => {
    recoveryCodes.value = await recoveryCodesRequest.get(
        RecoveryCodeController.index.url(),
    );
};

const showSetup = async (): Promise<void> => {
    const [code, key] = await Promise.all([
        qrCodeRequest.get(TwoFactorQrCodeController.show.url()),
        secretKeyRequest.get(TwoFactorSecretKeyController.show.url()),
    ]);

    qrCode.value = code.svg;
    secretKey.value = key.secretKey;
    confirmation.reset();
    isSettingUp.value = true;
};

// A setup started again begins with a new secret, never with one of a setup left half done.
const turnOn = (): void => {
    void afterPassword((): void => {
        router.post(
            TwoFactorAuthenticationController.store.url(),
            { force: true },
            {
                preserveScroll: true,
                onSuccess: (): void => {
                    void showSetup();
                },
            },
        );
    });
};

const confirm = (): void => {
    confirmation.post(ConfirmedTwoFactorAuthenticationController.store.url(), {
        errorBag: 'confirmTwoFactorAuthentication',
        preserveScroll: true,
        onSuccess: async (): Promise<void> => {
            isSettingUp.value = false;
            toast.success(t('admin.two_factor.turned_on'));

            await loadRecoveryCodes();
            isShowingRecoveryCodes.value = true;
        },
        onError: (): void => {
            clearErrorsLater(confirmation);
        },
    });
};

const turnOff = (): void => {
    if (!window.confirm(t('admin.two_factor.confirm_turn_off'))) {
        return;
    }

    void afterPassword((): void => {
        router.delete(TwoFactorAuthenticationController.destroy.url(), {
            preserveScroll: true,
            onSuccess: (): void => {
                toast.success(t('admin.two_factor.turned_off'));
            },
        });
    });
};

const toggle = (): void => {
    if (enabled) {
        turnOff();

        return;
    }

    turnOn();
};

const showRecoveryCodes = (): void => {
    void afterPassword((): void => {
        void loadRecoveryCodes().then((): void => {
            isShowingRecoveryCodes.value = true;
        });
    });
};

const regenerateRecoveryCodes = (): void => {
    router.post(
        RecoveryCodeController.store.url(),
        {},
        {
            preserveScroll: true,
            onSuccess: (): void => {
                void loadRecoveryCodes();
                toast.success(t('admin.two_factor.codes_made'));
            },
        },
    );
};

const copyText = (text: string, message: string): void => {
    void navigator.clipboard.writeText(text).then((): void => {
        toast.success(message);
    });
};
</script>

<template>
    <div class="mt-10 sm:mt-12">
        <div>
            <h2 class="text-base/7 font-semibold text-ink">
                {{ t('admin.two_factor.title') }}
            </h2>
            <p class="mt-1 max-w-2xl text-sm/6 text-shade-400">
                {{ t('admin.two_factor.description') }}
            </p>
        </div>

        <div
            class="mt-10 border-b border-ink/10 pb-12 sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:border-t sm:border-t-white/10 sm:py-6"
        >
            <p class="text-sm/6 font-medium text-ink sm:pt-1.5">
                {{ t('admin.two_factor.status') }}
            </p>
            <div class="mt-2 flex flex-col gap-2 sm:col-span-2 sm:mt-0">
                <span
                    data-test="two-factor-status"
                    class="text-sm/6 font-medium"
                    :class="
                        enabled
                            ? 'text-purple-600 dark:text-purple-400'
                            : 'text-shade-400'
                    "
                >
                    {{
                        enabled
                            ? t('admin.two_factor.on')
                            : t('admin.two_factor.off')
                    }}
                </span>

                <div class="flex flex-wrap items-center gap-4">
                    <!-- The switch shows what the server says: it changes once the second step is really on or off. -->
                    <Switch
                        :model-value="enabled"
                        data-test="two-factor-switch"
                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
                        :class="enabled ? 'bg-purple-600' : 'bg-ink/15'"
                        @update:model-value="toggle()"
                    >
                        <span class="sr-only">{{
                            t('admin.two_factor.title')
                        }}</span>
                        <span
                            aria-hidden="true"
                            class="pointer-events-none inline-block size-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                            :class="enabled ? 'translate-x-5' : 'translate-x-0'"
                        />
                    </Switch>

                    <button
                        v-if="enabled"
                        type="button"
                        class="text-sm font-medium text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300"
                        @click="showRecoveryCodes()"
                    >
                        {{ t('admin.two_factor.recovery_codes') }}
                    </button>
                </div>
            </div>
        </div>

        <PasswordConfirmationModal
            v-model="isConfirmingPassword"
            @confirmed="runActionAfterPassword()"
        />

        <Modal v-model="isSettingUp">
            <div class="mx-auto w-full max-w-sm">
                <h2 class="text-base/7 font-semibold">
                    {{ t('admin.two_factor.scan_title') }}
                </h2>
                <p class="mt-1 text-sm/6 text-shade-400">
                    {{ t('admin.two_factor.scan_description') }}
                </p>

                <!-- The QR code is an SVG Fortify draws on the server from the secret of this user. -->
                <div
                    class="mx-auto mt-6 w-fit rounded-lg bg-white p-3"
                    data-test="two-factor-qr-code"
                    v-html="qrCode"
                ></div>

                <div class="mt-4 text-center text-sm text-shade-400">
                    <p>{{ t('admin.two_factor.manual_key') }}</p>
                    <button
                        type="button"
                        class="mt-1 font-mono break-all text-ink hover:text-purple-700 dark:hover:text-purple-300"
                        data-test="two-factor-secret-key"
                        @click="
                            copyText(
                                secretKey,
                                t('admin.two_factor.key_copied'),
                            )
                        "
                    >
                        {{ secretKey }}
                    </button>
                </div>

                <form @submit.prevent="confirm()" class="mt-6 space-y-4">
                    <div class="flex flex-col">
                        <label for="twoFactorCode" class="mb-2 block text-sm">{{
                            t('admin.two_factor.code')
                        }}</label>
                        <input
                            id="twoFactorCode"
                            v-model="confirmation.code"
                            type="text"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            placeholder="123456"
                            class="w-full rounded border border-shade-700 bg-canvas/70 p-3 text-center font-mono text-lg tracking-[0.5em] focus:border-purple-500 focus:outline-hidden"
                        />
                        <div
                            v-if="confirmation.errors.code"
                            class="mt-1 text-sm text-red-500 dark:text-red-400"
                        >
                            {{ confirmation.errors.code }}
                        </div>
                    </div>

                    <button
                        type="submit"
                        data-test="two-factor-confirm"
                        class="flex w-full justify-center rounded-md bg-purple-700 px-3 py-2 text-sm font-semibold text-white hover:bg-purple-600"
                        :disabled="confirmation.processing"
                        :class="{
                            'cursor-not-allowed opacity-50':
                                confirmation.processing,
                        }"
                    >
                        <span v-if="!confirmation.processing">{{
                            t('admin.two_factor.turn_on')
                        }}</span>
                        <span v-else>{{
                            t('admin.two_factor.turning_on')
                        }}</span>
                    </button>
                </form>
            </div>
        </Modal>

        <Modal v-model="isShowingRecoveryCodes">
            <div class="mx-auto w-full max-w-sm">
                <h2 class="text-base/7 font-semibold">
                    {{ t('admin.two_factor.recovery_codes') }}
                </h2>
                <p class="mt-1 text-sm/6 text-shade-400">
                    {{ t('admin.two_factor.codes_description') }}
                </p>

                <ul
                    class="mt-6 grid grid-cols-1 gap-2 rounded-lg bg-ink/5 p-4 text-center font-mono text-sm sm:grid-cols-2 sm:text-xs"
                    data-test="two-factor-recovery-codes"
                >
                    <li v-for="code in recoveryCodes" :key="code">
                        {{ code }}
                    </li>
                </ul>

                <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                    <button
                        type="button"
                        class="flex-1 rounded-lg bg-ink/10 px-4 py-2 text-sm font-medium text-ink hover:bg-ink/20"
                        @click="
                            copyText(
                                recoveryCodes.join('\n'),
                                t('admin.two_factor.codes_copied'),
                            )
                        "
                    >
                        {{ t('admin.two_factor.copy') }}
                    </button>
                    <button
                        type="button"
                        class="flex-1 rounded-lg bg-ink/10 px-4 py-2 text-sm font-medium text-ink hover:bg-ink/20"
                        @click="regenerateRecoveryCodes()"
                    >
                        {{ t('admin.two_factor.make_new_codes') }}
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>
