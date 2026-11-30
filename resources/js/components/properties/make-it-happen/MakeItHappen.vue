<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { type Ref, ref, type ShallowRef, useTemplateRef } from 'vue';
import { toast } from 'vue3-toastify';

import PropertyMessageController from '@/actions/App/Http/Controllers/PropertyMessageController';
import ThreeStars from '@/components/icons/ThreeStarsIcon.vue';
import CaptchaWidget from '@/components/shared/captcha/CaptchaWidget.vue';
import DropdownInput from '@/components/shared/inputs/DropdownInput.vue';
import TextAreaInput from '@/components/shared/inputs/TextAreaInput.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import PrivacyPolicyModal from '@/components/shared/modals/privacy-policy-modal/PrivacyPolicyModal.vue';
import TermsOfUseModal from '@/components/shared/modals/terms-of-use-modal/TermsOfUseModal.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { MakeItHappenFormInterface } from '@/types/app/interfaces/MakeItHappenFormInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    locations,
    types,
    budgets,
}: {
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
    budgets: OptionInterface<PropertyMessageBudgetEnum>[];
} = defineProps<{
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
    budgets: OptionInterface<PropertyMessageBudgetEnum>[];
    bathrooms: OptionInterface<number>[];
    bedrooms: OptionInterface<number>[];
}>();

const successMessage: string =
    'Thank you for contacting us. We will get back to you as soon as possible.';
const showTermsOfUseModal: Ref<boolean> = ref<boolean>(false);
const showPrivacyPolicyModal: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<MakeItHappenFormInterface> =
    useForm<MakeItHappenFormInterface>({
        firstName: '',
        lastName: '',
        email: '',
        phone: '',
        location: null,
        propertyType: null,
        bathrooms: null,
        bedrooms: null,
        budget: '',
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

    form.post(PropertyMessageController.url(), {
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
    <section id="make-it-happen">
        <div class="bg-black text-white">
            <div class="container mx-auto px-4">
                <div class="mb-10">
                    <ThreeStars />
                    <h1 class="mb-4 text-2xl font-bold md:text-3xl">
                        Let's Make it Happen
                    </h1>
                    <p class="max-w-2xl text-gray-400">
                        Ready to take the first step toward your dream property?
                        Fill out the form below, and our Real Estate wizards
                        will work their magic to find your perfect match. Don't
                        wait, let's embark on this exciting journey together.
                    </p>
                </div>

                <div
                    class="rounded-lg border border-gray-800 bg-black/50 p-6 md:p-10"
                >
                    <form @submit.prevent="submit()">
                        <div
                            class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4"
                        >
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

                        <div
                            class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4"
                        >
                            <div class="flex flex-col">
                                <DropdownInput
                                    id="location"
                                    label="Preferred Location"
                                    v-model="form.location"
                                    placeholder="Select Location"
                                    :options="locations"
                                />
                                <div
                                    v-if="form.errors.location"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.location }}
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <DropdownInput
                                    id="propertyType"
                                    label="Property Type"
                                    v-model="form.propertyType"
                                    placeholder="Select Property Type"
                                    :options="types"
                                />
                                <div
                                    v-if="form.errors.propertyType"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.propertyType }}
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <DropdownInput
                                    id="bathroomCount"
                                    label="No. of Bathrooms"
                                    v-model="form.bathrooms"
                                    placeholder="Select no. of bathrooms"
                                    :options="bathrooms"
                                />
                                <div
                                    v-if="form.errors.bathrooms"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.bathrooms }}
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <DropdownInput
                                    id="bedroomCount"
                                    label="No. of Bedrooms"
                                    v-model="form.bedrooms"
                                    placeholder="Select no. of bedrooms"
                                    :options="bedrooms"
                                />
                                <div
                                    v-if="form.errors.bedrooms"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.bedrooms }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="flex flex-col">
                                <DropdownInput
                                    id="budget"
                                    label="Budget"
                                    v-model="form.budget"
                                    placeholder="Select Budget"
                                    :options="budgets"
                                />
                                <div
                                    v-if="form.errors.budget"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.budget }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-6">
                            <div class="flex flex-col">
                                <TextAreaInput
                                    id="message"
                                    label="Message"
                                    v-model="form.message"
                                    :rows="5"
                                    placeholder="Enter your Message here."
                                />
                                <div
                                    v-if="form.errors.message"
                                    class="mt-1 text-sm text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors.message }}
                                </div>
                            </div>
                        </div>

                        <div
                            class="flex flex-col justify-between md:flex-row md:items-center"
                        >
                            <div class="mb-4 md:mb-3.5 md:self-end">
                                <div class="flex items-center">
                                    <input
                                        type="checkbox"
                                        id="terms"
                                        v-model="form.termsAgreed"
                                        class="mt-1 h-4 w-4 rounded border-neutral-800 bg-neutral-900/30 text-purple-500 focus:ring-purple-500"
                                        required
                                    />
                                    <label
                                        for="terms"
                                        class="ml-2 text-sm text-gray-400"
                                    >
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
                                class="flex flex-col items-end sm:flex-row sm:items-end sm:justify-end md:flex-col lg:flex-row"
                            >
                                <CaptchaWidget
                                    ref="captcha"
                                    v-model="form.captchaToken"
                                    :error="form.errors.captchaToken"
                                    class="mb-4 max-sm:self-center sm:mr-4 sm:mb-0 md:mr-0 md:mb-4 lg:mr-4 lg:mb-0"
                                />
                                <button
                                    type="submit"
                                    class="rounded bg-purple-600 px-6 py-3 text-white transition duration-300 hover:bg-purple-700"
                                    :disabled="
                                        !form.termsAgreed || form.processing
                                    "
                                    :class="{
                                        'cursor-not-allowed opacity-50':
                                            !form.termsAgreed ||
                                            form.processing,
                                    }"
                                >
                                    <span v-if="!form.processing"
                                        >Send Your Message</span
                                    >
                                    <span v-else>Sending...</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <TermsOfUseModal v-model="showTermsOfUseModal" />
    <PrivacyPolicyModal v-model="showPrivacyPolicyModal" />
</template>
