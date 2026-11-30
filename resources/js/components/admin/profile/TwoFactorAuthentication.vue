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
            toast.success('Two-factor authentication is on.');

            await loadRecoveryCodes();
            isShowingRecoveryCodes.value = true;
        },
        onError: (): void => {
            clearErrorsLater(confirmation);
        },
    });
};

const turnOff = (): void => {
    if (!window.confirm('Turn off the second step of the login?')) {
        return;
    }

    void afterPassword((): void => {
        router.delete(TwoFactorAuthenticationController.destroy.url(), {
            preserveScroll: true,
            onSuccess: (): void => {
                toast.success('Two-factor authentication is off.');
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
                toast.success('New recovery codes were made.');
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
            <h2 class="text-base/7 font-semibold text-white">
                Two-factor authentication
            </h2>
            <p class="mt-1 max-w-2xl text-sm/6 text-gray-400">
                After your password, the login also asks for a code from an
                authenticator app on your phone.
            </p>
        </div>

        <div
            class="mt-10 border-b border-white/10 pb-12 sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:border-t sm:border-t-white/10 sm:py-6"
        >
            <p class="text-sm/6 font-medium text-white sm:pt-1.5">Status</p>
            <div class="mt-2 flex flex-col gap-2 sm:col-span-2 sm:mt-0">
                <span
                    data-test="two-factor-status"
                    class="text-sm/6 font-medium"
                    :class="enabled ? 'text-purple-400' : 'text-gray-400'"
                >
                    {{ enabled ? 'On' : 'Off' }}
                </span>

                <div class="flex flex-wrap items-center gap-4">
                    <!-- The switch shows what the server says: it changes once the second step is really on or off. -->
                    <Switch
                        :model-value="enabled"
                        data-test="two-factor-switch"
                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
                        :class="enabled ? 'bg-purple-600' : 'bg-white/15'"
                        @update:model-value="toggle()"
                    >
                        <span class="sr-only">Two-factor authentication</span>
                        <span
                            aria-hidden="true"
                            class="pointer-events-none inline-block size-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                            :class="enabled ? 'translate-x-5' : 'translate-x-0'"
                        />
                    </Switch>

                    <button
                        v-if="enabled"
                        type="button"
                        class="text-sm font-medium text-purple-400 hover:text-purple-300"
                        @click="showRecoveryCodes()"
                    >
                        Recovery codes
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
                <h2 class="text-base/7 font-semibold">Scan the code</h2>
                <p class="mt-1 text-sm/6 text-gray-400">
                    Scan it with your authenticator app, then enter the 6-digit
                    code the app shows.
                </p>

                <!-- The QR code is an SVG Fortify draws on the server from the secret of this user. -->
                <div
                    class="mx-auto mt-6 w-fit rounded-lg bg-white p-3"
                    data-test="two-factor-qr-code"
                    v-html="qrCode"
                ></div>

                <div class="mt-4 text-center text-sm text-gray-400">
                    <p>Or enter this key by hand:</p>
                    <button
                        type="button"
                        class="mt-1 font-mono break-all text-white hover:text-purple-300"
                        data-test="two-factor-secret-key"
                        @click="copyText(secretKey, 'The key was copied.')"
                    >
                        {{ secretKey }}
                    </button>
                </div>

                <form @submit.prevent="confirm()" class="mt-6 space-y-4">
                    <div class="flex flex-col">
                        <label for="twoFactorCode" class="mb-2 block text-sm"
                            >Code</label
                        >
                        <input
                            id="twoFactorCode"
                            v-model="confirmation.code"
                            type="text"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            placeholder="123456"
                            class="w-full rounded border border-gray-700 bg-black/70 p-3 text-center font-mono text-lg tracking-[0.5em] focus:border-purple-500 focus:outline-hidden"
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
                        <span v-if="!confirmation.processing">Turn on</span>
                        <span v-else>Turning on...</span>
                    </button>
                </form>
            </div>
        </Modal>

        <Modal v-model="isShowingRecoveryCodes">
            <div class="mx-auto w-full max-w-sm">
                <h2 class="text-base/7 font-semibold">Recovery codes</h2>
                <p class="mt-1 text-sm/6 text-gray-400">
                    Keep them somewhere safe. Each one lets you in once if you
                    lose your phone.
                </p>

                <ul
                    class="mt-6 grid grid-cols-1 gap-2 rounded-lg bg-white/5 p-4 text-center font-mono text-sm sm:grid-cols-2 sm:text-xs"
                    data-test="two-factor-recovery-codes"
                >
                    <li v-for="code in recoveryCodes" :key="code">
                        {{ code }}
                    </li>
                </ul>

                <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                    <button
                        type="button"
                        class="flex-1 rounded-lg bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20"
                        @click="
                            copyText(
                                recoveryCodes.join('\n'),
                                'The codes were copied.',
                            )
                        "
                    >
                        Copy
                    </button>
                    <button
                        type="button"
                        class="flex-1 rounded-lg bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20"
                        @click="regenerateRecoveryCodes()"
                    >
                        Make new codes
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>
