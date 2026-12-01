<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

import ProfileController from '@/actions/App/Http/Controllers/Admin/ProfileController';
import TwoFactorAuthentication from '@/components/admin/profile/TwoFactorAuthentication.vue';
import ImageInput from '@/components/shared/inputs/ImageInput.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import { useAuthUser } from '@/composables/useAuthUser';
import { clearErrorsLater, displayFormErrors } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import { FormMethodEnum } from '@/types/admin/enums/FormMethodEnum';
import type { ProfileFormInterface } from '@/types/admin/interfaces/ProfileFormInterface';
import type { ErrorInterface } from '@/types/app/interfaces/ErrorInterface';
import type { UserInterface } from '@/types/app/interfaces/UserInterface';

const { twoFactorEnabled }: { twoFactorEnabled: boolean } = defineProps<{
    twoFactorEnabled: boolean;
}>();

const user: UserInterface = useAuthUser().value;

const name: Ref<string> = ref<string>(user.name || '');
const thumbnail: Ref<string> = ref<string>(user.thumbnail || '');

const form: InertiaForm<ProfileFormInterface> = useForm<ProfileFormInterface>({
    name: '',
    currentPassword: '',
    password: '',
    passwordConfirmation: '',
    thumbnail: null,
});

const submit = (): void => {
    form.transform((data: ProfileFormInterface): ProfileFormInterface => {
        return {
            ...data,
            name: name.value,
            _method: FormMethodEnum.Patch,
        };
    });

    // A file only travels in a POST, so the form is posted and spoofs the PATCH with _method.
    form.post(ProfileController.update.url(), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: (): void => {
            form.reset('currentPassword', 'password', 'passwordConfirmation');

            toast.success(t('admin.profile.saved'));
        },
        onError: (errors: ErrorInterface): void => {
            displayFormErrors(errors);

            clearErrorsLater(form);
        },
    });
};
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col rounded-xl bg-canvas p-4 text-ink md:p-6"
    >
        <div class="min-h-0 flex-1 overflow-auto pr-3 md:pr-4">
            <form @submit.prevent="submit()">
                <div class="space-y-12 sm:space-y-16">
                    <div>
                        <div>
                            <h2 class="text-base/7 font-semibold text-ink">
                                {{ t('admin.profile.title') }}
                            </h2>
                            <p class="mt-1 max-w-2xl text-sm/6 text-shade-400">
                                {{ t('admin.profile.description') }}
                            </p>
                        </div>

                        <div
                            class="mt-10 space-y-8 border-b border-ink/10 pb-12 sm:space-y-0 sm:divide-y sm:divide-ink/10 sm:border-t sm:border-t-white/10 sm:pb-0"
                        >
                            <div
                                class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6"
                            >
                                <label
                                    for="name"
                                    class="block text-sm/6 font-medium text-ink sm:pt-1.5"
                                    >{{ t('admin.profile.name') }}</label
                                >
                                <div
                                    class="mt-2 w-full max-w-2xl sm:col-span-2 sm:mt-0"
                                >
                                    <div
                                        class="flex w-full max-w-2xl items-center rounded-md outline-1 -outline-offset-1 outline-ink/10 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-purple-500"
                                    >
                                        <TextInput
                                            id="name"
                                            label=""
                                            v-model="name"
                                            type="text"
                                            :placeholder="
                                                t(
                                                    'admin.profile.name_placeholder',
                                                )
                                            "
                                            class="w-full"
                                        />
                                    </div>
                                    <div
                                        v-if="form.errors.name"
                                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                                    >
                                        {{ form.errors.name }}
                                    </div>
                                </div>
                            </div>

                            <div
                                class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6"
                            >
                                <label
                                    for="currentPassword"
                                    class="block text-sm/6 font-medium text-ink sm:pt-1.5"
                                    >{{
                                        t('admin.profile.current_password')
                                    }}</label
                                >
                                <div
                                    class="mt-2 w-full max-w-2xl sm:col-span-2 sm:mt-0"
                                >
                                    <div
                                        class="flex w-full max-w-2xl items-center rounded-md outline-1 -outline-offset-1 outline-ink/10 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-purple-500"
                                    >
                                        <TextInput
                                            id="currentPassword"
                                            label=""
                                            v-model="form.currentPassword"
                                            type="password"
                                            :placeholder="
                                                t(
                                                    'admin.profile.current_password_placeholder',
                                                )
                                            "
                                            class="w-full"
                                        />
                                    </div>
                                    <div
                                        v-if="form.errors.currentPassword"
                                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                                    >
                                        {{ form.errors.currentPassword }}
                                    </div>
                                </div>
                            </div>

                            <div
                                class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6"
                            >
                                <label
                                    for="password"
                                    class="block text-sm/6 font-medium text-ink sm:pt-1.5"
                                    >{{ t('admin.profile.password') }}</label
                                >
                                <div
                                    class="mt-2 w-full max-w-2xl sm:col-span-2 sm:mt-0"
                                >
                                    <div
                                        class="flex w-full max-w-2xl items-center rounded-md outline-1 -outline-offset-1 outline-ink/10 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-purple-500"
                                    >
                                        <TextInput
                                            id="password"
                                            label=""
                                            v-model="form.password"
                                            type="password"
                                            :placeholder="
                                                t(
                                                    'admin.profile.password_placeholder',
                                                )
                                            "
                                            class="w-full"
                                        />
                                    </div>
                                    <div
                                        v-if="form.errors.password"
                                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                                    >
                                        {{ form.errors.password }}
                                    </div>
                                </div>
                            </div>

                            <div
                                class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6"
                            >
                                <label
                                    for="passwordConfirmation"
                                    class="block text-sm/6 font-medium text-ink sm:pt-1.5"
                                    >{{
                                        t('admin.profile.password_confirmation')
                                    }}</label
                                >
                                <div
                                    class="mt-2 w-full max-w-2xl sm:col-span-2 sm:mt-0"
                                >
                                    <div
                                        class="flex w-full max-w-2xl items-center rounded-md outline-1 -outline-offset-1 outline-ink/10 focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-purple-500"
                                    >
                                        <TextInput
                                            id="passwordConfirmation"
                                            label=""
                                            v-model="form.passwordConfirmation"
                                            type="password"
                                            :placeholder="
                                                t(
                                                    'admin.profile.password_confirmation_placeholder',
                                                )
                                            "
                                            class="w-full"
                                        />
                                    </div>
                                    <div
                                        v-if="form.errors.passwordConfirmation"
                                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                                    >
                                        {{ form.errors.passwordConfirmation }}
                                    </div>
                                </div>
                            </div>

                            <div
                                class="sm:grid sm:grid-cols-3 sm:items-start sm:gap-4 sm:py-6"
                            >
                                <label
                                    for="thumbnail"
                                    class="block text-sm/6 font-medium text-ink sm:pt-1.5"
                                    >{{ t('admin.profile.thumbnail') }}</label
                                >
                                <!-- Save sits on the last row of the form, where the fields end, so it never scrolls out of reach. -->
                                <div
                                    class="mt-2 flex w-full max-w-2xl flex-wrap items-end justify-between gap-4 sm:col-span-2 sm:mt-0"
                                >
                                    <ImageInput
                                        id="thumbnail"
                                        label=""
                                        :alt="t('admin.profile.thumbnail')"
                                        :button-text="t('admin.profile.change')"
                                        v-model="form.thumbnail"
                                        :default-image="thumbnail"
                                    />
                                    <button
                                        type="submit"
                                        class="mb-1.5 rounded-lg bg-purple-600 px-4 py-2 text-sm font-medium text-white hover:bg-purple-700"
                                        :disabled="form.processing"
                                        :class="{
                                            'cursor-not-allowed opacity-50':
                                                form.processing,
                                        }"
                                    >
                                        <span v-if="!form.processing">{{
                                            t('shared.actions.save')
                                        }}</span>
                                        <span v-else>{{
                                            t('shared.actions.saving')
                                        }}</span>
                                    </button>
                                </div>
                                <div
                                    v-if="form.errors.thumbnail"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.thumbnail }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <TwoFactorAuthentication :enabled="twoFactorEnabled" />
        </div>
    </div>
</template>
