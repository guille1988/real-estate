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
import ContentModal from '@/components/shared/modals/content-modal/ContentModal.vue';
import { clearErrorsLater } from '@/lib/errorHandling';
import { content, t } from '@/lib/translations';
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
    <section id="make-it-happen">
        <div class="bg-canvas text-ink">
            <div class="container mx-auto px-4">
                <div class="mb-10">
                    <ThreeStars />
                    <h1 class="mb-4 text-2xl font-bold md:text-3xl">
                        {{ t('properties.make_it_happen.title') }}
                    </h1>
                    <p class="max-w-2xl text-shade-400">
                        {{ t('properties.make_it_happen.description') }}
                    </p>
                </div>

                <div
                    class="rounded-lg border border-shade-800 bg-canvas/50 p-6 md:p-10"
                >
                    <form @submit.prevent="submit()">
                        <div
                            class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4"
                        >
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

                        <div
                            class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4"
                        >
                            <div class="flex flex-col">
                                <DropdownInput
                                    id="location"
                                    :label="
                                        t('properties.make_it_happen.location')
                                    "
                                    v-model="form.location"
                                    :placeholder="
                                        t(
                                            'properties.make_it_happen.location_placeholder',
                                        )
                                    "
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
                                    :label="t('properties.make_it_happen.type')"
                                    v-model="form.propertyType"
                                    :placeholder="
                                        t(
                                            'properties.make_it_happen.type_placeholder',
                                        )
                                    "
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
                                    :label="
                                        t('properties.make_it_happen.bathrooms')
                                    "
                                    v-model="form.bathrooms"
                                    :placeholder="
                                        t(
                                            'properties.make_it_happen.bathrooms_placeholder',
                                        )
                                    "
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
                                    :label="
                                        t('properties.make_it_happen.bedrooms')
                                    "
                                    v-model="form.bedrooms"
                                    :placeholder="
                                        t(
                                            'properties.make_it_happen.bedrooms_placeholder',
                                        )
                                    "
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
                                    :label="
                                        t('properties.make_it_happen.budget')
                                    "
                                    v-model="form.budget"
                                    :placeholder="
                                        t(
                                            'properties.make_it_happen.budget_placeholder',
                                        )
                                    "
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
                                    :label="t('contact.form.message')"
                                    v-model="form.message"
                                    :rows="5"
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

                        <div
                            class="flex flex-col justify-between md:flex-row md:items-center"
                        >
                            <div class="mb-4 md:mb-3.5 md:self-end">
                                <div class="flex items-center">
                                    <input
                                        type="checkbox"
                                        id="terms"
                                        v-model="form.termsAgreed"
                                        class="mt-1 h-4 w-4 rounded border-shade-neutral-800 bg-shade-neutral-900/30 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                                        required
                                    />
                                    <label
                                        for="terms"
                                        class="ml-2 text-sm text-shade-400"
                                    >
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
                                    <span v-if="!form.processing">{{
                                        t('contact.form.submit')
                                    }}</span>
                                    <span v-else>{{
                                        t('contact.form.sending')
                                    }}</span>
                                </button>
                            </div>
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
