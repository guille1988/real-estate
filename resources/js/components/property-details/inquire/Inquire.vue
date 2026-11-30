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
import PrivacyPolicyModal from '@/components/shared/modals/privacy-policy-modal/PrivacyPolicyModal.vue';
import TermsOfUseModal from '@/components/shared/modals/terms-of-use-modal/TermsOfUseModal.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import type { InquireFormInterface } from '@/types/app/interfaces/InquireFormInterface';

const { propertyUuid }: { propertyUuid: string } = defineProps<{
    propertyUuid: string;
    title: string;
}>();

const successMessage: string =
    'Thank you for contacting us. We will get back to you as soon as possible.';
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
    <section class="w-full bg-black py-8 text-white">
        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="md:col-span-1">
                    <ThreeStars />
                    <h2 class="mb-4 text-3xl font-medium">
                        Inquire About <br />
                        {{ title }}
                    </h2>
                    <p class="text-gray-400">
                        Interested in this property? Fill out the form below,
                        and our real estate experts will get back to you with
                        more details, including scheduling a viewing and
                        answering any questions you may have.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <form
                        @submit.prevent="submit()"
                        class="rounded-lg border border-gray-800 bg-black p-6 shadow-lg"
                    >
                        <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col">
                                <TextInput
                                    id="firstName"
                                    label="First Name"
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
                                    label="Last Name"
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
                        </div>

                        <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col">
                                <TextInput
                                    id="email"
                                    label="Email"
                                    v-model="form.email"
                                    type="email"
                                    placeholder="Enter your Email"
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
                                    label="Phone"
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
                        </div>
                        <div class="mb-6">
                            <div class="flex flex-col">
                                <TextAreaInput
                                    id="message"
                                    label="Message"
                                    v-model="form.message"
                                    :rows="4"
                                    placeholder="Enter your Message here"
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
                            <div class="flex items-center">
                                <CheckboxInput
                                    id="termsAgreed"
                                    label="I agree with "
                                    v-model="form.termsAgreed"
                                    text-class="text-gray-400"
                                />
                                <button
                                    type="button"
                                    class="ml-1 text-purple-500 hover:text-purple-400"
                                    @click="openTermsOfUseModal()"
                                >
                                    Terms of Use
                                </button>
                                <span class="mx-1 text-gray-400">and</span>
                                <button
                                    type="button"
                                    class="text-purple-500 hover:text-purple-400"
                                    @click="openPrivacyPolicyModal()"
                                >
                                    Privacy Policy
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
                                <span v-if="!form.processing"
                                    >Send Your Message</span
                                >
                                <span v-else>Sending...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <TermsOfUseModal v-model="showTermsOfUseModal" />
    <PrivacyPolicyModal v-model="showPrivacyPolicyModal" />
</template>
