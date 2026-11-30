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
import PrivacyPolicyModal from '@/components/shared/modals/privacy-policy-modal/PrivacyPolicyModal.vue';
import TermsOfUseModal from '@/components/shared/modals/terms-of-use-modal/TermsOfUseModal.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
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

const successMessage: string =
    'Thank you for contacting us. We will get back to you as soon as possible.';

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
            toast.success(successMessage);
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
    <section class="w-full bg-black py-8 text-white" id="lets-connect">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="mb-12">
                <ThreeStars />
                <h2 class="mb-4 text-3xl font-medium">Let's Connect</h2>
                <p class="w-full text-gray-400">
                    We're excited to connect with you and learn more about your
                    real estate goals. Use the form below to get in touch with
                    Real estate.
                </p>
                <p class="w-full text-gray-400">
                    Whether you're a prospective client, partner, or simply
                    curious about our services, we're here to answer your
                    questions and provide the assistance you need.
                </p>
            </div>

            <form @submit.prevent="submit()" class="w-full">
                <div class="mb-8 grid gap-6 md:grid-cols-2">
                    <div class="flex flex-col">
                        <TextInput
                            id="firstName"
                            label="First Name:"
                            v-model="form.firstName"
                            type="text"
                            placeholder="Enter First Name"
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
                            label="Last Name:"
                            v-model="form.lastName"
                            type="text"
                            placeholder="Enter Last Name"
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
                            label="Email:"
                            v-model="form.email"
                            type="email"
                            placeholder="Enter Your E-mail"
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
                            label="Phone:"
                            v-model="form.phone"
                            type="tel"
                            placeholder="Enter Phone Number"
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
                            label="Inquiry Type:"
                            v-model="form.inquiryType"
                            placeholder="Select Inquiry Type"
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
                            label="How Did You Hear About Us?:"
                            v-model="form.source"
                            placeholder="Select Source"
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
                        label="Message:"
                        v-model="form.message"
                        :rows="6"
                        placeholder="Enter Your Message Here"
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
                            class="mt-1 h-4 w-4 rounded border-neutral-800 bg-neutral-900/30 text-purple-500 focus:ring-purple-500"
                            required
                        />
                        <label for="terms" class="ml-2 text-sm text-gray-400">
                            I agree with
                            <button
                                type="button"
                                class="text-purple-500 hover:text-purple-400"
                                @click="openTermsOfUseModal()"
                            >
                                Terms of Use
                            </button>
                            and
                            <button
                                type="button"
                                class="text-purple-500 hover:text-purple-400"
                                @click="openPrivacyPolicyModal()"
                            >
                                Privacy Policy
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
                        <span v-if="!form.processing">Send Your Message</span>
                        <span v-else>Sending...</span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <TermsOfUseModal v-model="showTermsOfUseModal" />
    <PrivacyPolicyModal v-model="showPrivacyPolicyModal" />
</template>
