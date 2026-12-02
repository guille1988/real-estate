<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import type { Ref, ShallowRef } from 'vue';
import { ref, useTemplateRef } from 'vue';
import { toast } from 'vue3-toastify';

import ContactController from '@/actions/App/Http/Controllers/ContactController';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import CaptchaWidget from '@/components/shared/captcha/CaptchaWidget.vue';
import DropdownInput from '@/components/shared/inputs/DropdownInput.vue';
import TextAreaInput from '@/components/shared/inputs/TextAreaInput.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import { content, t } from '@/lib/translations';
import type { ContactMessageInquiryTypeEnum } from '@/types/app/enums/ContactMessageInquiryTypeEnum';
import type { ContactMessageSourceEnum } from '@/types/app/enums/ContactMessageSourceEnum';
import type { LetsConnectFormInterface } from '@/types/app/interfaces/LetsConnectFormInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    inquiryTypes,
    sources,
}: {
    inquiryTypes: OptionInterface<ContactMessageInquiryTypeEnum>[];
    sources: OptionInterface<ContactMessageSourceEnum>[];
} = defineProps<{
    inquiryTypes: OptionInterface<ContactMessageInquiryTypeEnum>[];
    sources: OptionInterface<ContactMessageSourceEnum>[];
}>();

const showTermsOfUseModal: Ref<boolean> = ref<boolean>(false);
const showPrivacyPolicyModal: Ref<boolean> = ref<boolean>(false);

const openTermsOfUseModal = (): void => {
    showTermsOfUseModal.value = true;
};

const openPrivacyPolicyModal = (): void => {
    showPrivacyPolicyModal.value = true;
};

const form: InertiaForm<LetsConnectFormInterface> =
    useForm<LetsConnectFormInterface>({
        firstName: '',
        lastName: '',
        email: '',
        phone: '',
        inquiryType: null,
        source: null,
        message: '',
        termsAgreed: false,
        captchaToken: '',
    });

const captcha: Readonly<ShallowRef<InstanceType<typeof CaptchaWidget> | null>> =
    useTemplateRef('captcha');

const submit = (): void => {
    form.post(ContactController.store.url(), {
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
    <section class="w-full bg-canvas py-8 text-ink" id="lets-connect">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12">
                <ThreeStars />
                <h2 class="mb-4 text-3xl font-medium">
                    {{ t('contact.lets_connect.title') }}
                </h2>
                <p class="w-full text-shade-400">
                    {{ t('contact.lets_connect.introduction') }}
                </p>
                <p class="w-full text-shade-400">
                    {{ t('contact.lets_connect.audience') }}
                </p>
            </div>

            <form @submit.prevent="submit()" class="w-full">
                <div class="mb-8 grid gap-6 md:grid-cols-2">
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

                    <div class="flex flex-col">
                        <TextInput
                            id="email"
                            :label="t('contact.form.email')"
                            v-model="form.email"
                            type="email"
                            :placeholder="t('contact.form.email_placeholder')"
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
                            :placeholder="t('contact.form.phone_placeholder')"
                        />
                        <div
                            v-if="form.errors.phone"
                            class="mt-1 text-sm text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.phone }}
                        </div>
                    </div>

                    <div class="flex flex-col">
                        <DropdownInput
                            id="inquiryType"
                            :label="t('contact.form.inquiry_type')"
                            v-model="form.inquiryType"
                            :placeholder="
                                t('contact.form.inquiry_type_placeholder')
                            "
                            :options="inquiryTypes"
                        />
                        <div
                            v-if="form.errors.inquiryType"
                            class="mt-1 text-sm text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.inquiryType }}
                        </div>
                    </div>

                    <div class="flex flex-col">
                        <DropdownInput
                            id="source"
                            :label="t('contact.form.source')"
                            v-model="form.source"
                            :placeholder="t('contact.form.source_placeholder')"
                            :options="sources"
                        />
                        <div
                            v-if="form.errors.source"
                            class="mt-1 text-sm text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.source }}
                        </div>
                    </div>
                </div>

                <div class="mb-6 flex flex-col">
                    <TextAreaInput
                        id="message"
                        :label="t('contact.form.message')"
                        v-model="form.message"
                        :rows="6"
                        :placeholder="t('contact.form.message_placeholder')"
                    />
                    <div
                        v-if="form.errors.message"
                        class="mt-1 text-sm text-red-500 dark:text-red-400"
                    >
                        {{ form.errors.message }}
                    </div>
                </div>

                <div class="mb-8 flex items-start">
                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            id="terms"
                            v-model="form.termsAgreed"
                            class="mt-1 h-4 w-4 rounded border-shade-neutral-800 bg-shade-neutral-900/30 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                            required
                        />
                        <label for="terms" class="ml-2 text-sm text-shade-400">
                            {{ t('contact.form.agree') }}
                            <button
                                type="button"
                                class="text-purple-600 hover:text-purple-600 dark:text-purple-500 dark:hover:text-purple-400"
                                @click="openTermsOfUseModal()"
                            >
                                {{ t('contact.form.terms') }}
                            </button>
                            {{ t('contact.form.and') }}
                            <button
                                type="button"
                                class="text-purple-600 hover:text-purple-600 dark:text-purple-500 dark:hover:text-purple-400"
                                @click="openPrivacyPolicyModal()"
                            >
                                {{ t('contact.form.privacy') }}
                            </button>
                        </label>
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
                        class="rounded-lg bg-purple-600 px-6 py-3 font-medium text-white hover:bg-purple-700"
                        :disabled="!form.termsAgreed || form.processing"
                        :class="{
                            'cursor-not-allowed opacity-50':
                                !form.termsAgreed || form.processing,
                        }"
                    >
                        <span v-if="!form.processing">{{
                            t('contact.form.submit')
                        }}</span>
                        <span v-else>{{ t('contact.form.sending') }}</span>
                    </button>
                </div>
            </form>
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
