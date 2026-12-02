<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { ref, type Ref, type ShallowRef, useTemplateRef } from 'vue';
import { toast } from 'vue3-toastify';

import PropertyInquiryController from '@/actions/App/Http/Controllers/PropertyInquiryController';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import CaptchaWidget from '@/components/shared/captcha/CaptchaWidget.vue';
import CheckboxInput from '@/components/shared/inputs/CheckboxInput.vue';
import TextAreaInput from '@/components/shared/inputs/TextAreaInput.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import { content, t } from '@/lib/translations';
import type { InquireFormInterface } from '@/types/app/interfaces/InquireFormInterface';

const { propertyUuid }: { propertyUuid: string } = defineProps<{
    propertyUuid: string;
    title: string;
}>();

const showTermsOfUseModal: Ref<boolean> = ref<boolean>(false);
const showPrivacyPolicyModal: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<InquireFormInterface> = useForm<InquireFormInterface>({
    firstName: '',
    lastName: '',
    email: '',
    phone: '',
    message: '',
    termsAgreed: false,
    captchaToken: '',
});

const captcha: Readonly<ShallowRef<InstanceType<typeof CaptchaWidget> | null>> =
    useTemplateRef('captcha');

const openTermsOfUseModal = (): void => {
    showTermsOfUseModal.value = true;
};

const openPrivacyPolicyModal = (): void => {
    showPrivacyPolicyModal.value = true;
};

const submit = (): void => {
    if (!form.termsAgreed) {
        return;
    }

    form.post(PropertyInquiryController.url(propertyUuid), {
        preserveScroll: true,
        onSuccess: (): void => {
            form.reset();
            toast.success(t('contact.form.sent'));
        },
        onError: (): void => {
            clearErrorsLater(form);
        },
        onFinish: (): void => {
            captcha.value?.reset();
        },
    });
};
</script>

<template>
    <section class="w-full bg-canvas py-8 text-ink">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="md:col-span-1">
                    <ThreeStars />
                    <h2 class="mb-4 text-3xl font-medium">
                        {{ t('property.inquire.title') }} <br />
                        {{ title }}
                    </h2>
                    <p class="text-shade-400">
                        {{ t('property.inquire.description') }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <form
                        @submit.prevent="submit()"
                        class="rounded-lg border border-shade-800 bg-canvas p-6 shadow-lg"
                    >
                        <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col">
                                <TextInput
                                    id="firstName"
                                    :label="t('contact.form.first_name')"
                                    v-model="form.firstName"
                                    type="text"
                                    :placeholder="
                                        t('contact.form.first_name_placeholder')
                                    "
                                />
                                <div
                                    v-if="form.errors.firstName"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.firstName }}
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <TextInput
                                    id="lastName"
                                    :label="t('contact.form.last_name')"
                                    v-model="form.lastName"
                                    type="text"
                                    :placeholder="
                                        t('contact.form.last_name_placeholder')
                                    "
                                />
                                <div
                                    v-if="form.errors.lastName"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.lastName }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col">
                                <TextInput
                                    id="email"
                                    :label="t('contact.form.email')"
                                    v-model="form.email"
                                    type="email"
                                    :placeholder="
                                        t('contact.form.email_placeholder')
                                    "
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
                                    id="phone"
                                    :label="t('contact.form.phone')"
                                    v-model="form.phone"
                                    type="tel"
                                    :placeholder="
                                        t('contact.form.phone_placeholder')
                                    "
                                />
                                <div
                                    v-if="form.errors.phone"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.phone }}
                                </div>
                            </div>
                        </div>
                        <div class="mb-6">
                            <div class="flex flex-col">
                                <TextAreaInput
                                    id="message"
                                    :label="t('contact.form.message')"
                                    v-model="form.message"
                                    :rows="4"
                                    :placeholder="
                                        t('contact.form.message_placeholder')
                                    "
                                />
                                <div
                                    v-if="form.errors.message"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.message }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-6">
                            <div class="flex flex-wrap items-center gap-y-1">
                                <CheckboxInput
                                    id="termsAgreed"
                                    :label="t('contact.form.agree') + ' '"
                                    v-model="form.termsAgreed"
                                    text-class="text-shade-400"
                                />
                                <button
                                    type="button"
                                    class="ml-1 whitespace-nowrap text-purple-600 hover:text-purple-600 dark:text-purple-500 dark:hover:text-purple-400"
                                    @click="openTermsOfUseModal()"
                                >
                                    {{ t('contact.form.terms') }}
                                </button>
                                <span
                                    class="mx-1 whitespace-nowrap text-shade-400"
                                    >{{ t('contact.form.and') }}</span
                                >
                                <button
                                    type="button"
                                    class="whitespace-nowrap text-purple-600 hover:text-purple-600 dark:text-purple-500 dark:hover:text-purple-400"
                                    @click="openPrivacyPolicyModal()"
                                >
                                    {{ t('contact.form.privacy') }}
                                </button>
                            </div>
                        </div>

                        <div
                            class="flex flex-col items-end sm:flex-row sm:items-end sm:justify-end"
                        >
                            <CaptchaWidget
                                ref="captcha"
                                v-model="form.captchaToken"
                                :error="form.errors.captchaToken"
                                class="mb-4 max-sm:self-center sm:mr-4 sm:mb-0"
                            />
                            <button
                                type="submit"
                                class="rounded-lg bg-purple-600 px-6 py-3 text-white transition-colors duration-200 hover:bg-purple-700"
                                :disabled="!form.termsAgreed || form.processing"
                                :class="{
                                    'cursor-not-allowed opacity-50':
                                        !form.termsAgreed || form.processing,
                                }"
                            >
                                <span v-if="!form.processing">{{
                                    t('contact.form.submit')
                                }}</span>
                                <span v-else>{{
                                    t('contact.form.sending')
                                }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <ContentModal
        v-model="showTermsOfUseModal"
        :title="content('legal').terms.title"
        :items="content('legal').terms.items"
    />
    <ContentModal
        v-model="showPrivacyPolicyModal"
        :title="content('legal').privacy.title"
        :items="content('legal').privacy.items"
    />
</template>
