<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';

import LoginController from '@/actions/App/Http/Controllers/Admin/LoginController';
import AppearanceController from '@/actions/App/Http/Controllers/AppearanceController';
import RealEstateIcon from '@/components/icons/RealEstateIcon.vue';
import AppearanceSwitcher from '@/components/shared/appearance/AppearanceSwitcher.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import LocaleSwitcher from '@/components/shared/locale/LocaleSwitcher.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import { update } from '@/routes/locale';
import type { LoginFormInterface } from '@/types/admin/interfaces/LoginFormInterface';

const form: InertiaForm<LoginFormInterface> = useForm<LoginFormInterface>({
    email: '',
    password: '',
});

const submit = (): void => {
    form.post(LoginController.store.url(), {
        preserveScroll: true,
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
        </div>

        <div class="mt-10 text-ink sm:mx-auto sm:w-full sm:max-w-sm">
            <form @submit.prevent="submit()" class="w-full space-y-6">
                <div class="flex flex-col">
                    <TextInput
                        id="email"
                        :label="t('admin.auth.email')"
                        v-model="form.email"
                        type="email"
                        :placeholder="t('admin.auth.email_placeholder')"
                    />
                    <div
                        v-if="form.errors.email"
                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                    >
                        {{ form.errors.email }}
                    </div>
                </div>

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
                            t('admin.auth.sign_in')
                        }}</span>
                        <span v-else>{{ t('admin.auth.signing_in') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
