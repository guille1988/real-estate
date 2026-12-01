<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

import PricingDetailController from '@/actions/App/Http/Controllers/Admin/PricingDetailController';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import DropdownInput from '@/components/shared/inputs/DropdownInput.vue';
import NumericInput from '@/components/shared/inputs/NumericInput.vue';
import SearchTextInput from '@/components/shared/inputs/SearchTextInput.vue';
import TextAreaInput from '@/components/shared/inputs/TextAreaInput.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import { clearErrorsLater, displayFormErrors } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';
import type { StorePricingDetailInterface } from '@/types/admin/interfaces/StorePricingDetailInterface';
import type { ErrorInterface } from '@/types/app/interfaces/ErrorInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    properties: OptionInterface<number | string>[];
    categories: OptionInterface<PricingDetailCategoryEnum>[];
}>();

const disabled: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<StorePricingDetailInterface> =
    useForm<StorePricingDetailInterface>({
        property: null,
        category: null,
        pricingDetails: [],
    });

const addPricingDetail = (): void => {
    if (form.processing) {
        return;
    }
    form.pricingDetails.push({ name: '', description: '', price: 0 });
};

const removePricingDetail = (index: number): void => {
    if (form.processing) {
        return;
    }
    const confirmed: boolean = confirm(
        t('admin.pricing_details.create.confirm_remove'),
    );
    if (!confirmed) {
        return;
    }
    form.pricingDetails.splice(index, 1);
};

const removeAllPricingDetails = (): void => {
    if (form.processing || form.pricingDetails.length === 0) {
        return;
    }
    const confirmed: boolean = confirm(
        t('admin.pricing_details.create.confirm_remove_all'),
    );
    if (!confirmed) {
        return;
    }
    form.pricingDetails.splice(0, form.pricingDetails.length);
    form.clearErrors();
};

const submit = (): void => {
    if (form.processing || disabled.value) {
        return;
    }

    disabled.value = true;

    form.post(PricingDetailController.store.url(), {
        preserveScroll: true,
        onSuccess: (): void => {
            form.reset();
            toast.success(t('admin.pricing_details.create.created'));
        },
        onError: (errors: ErrorInterface): void => {
            displayFormErrors(errors);

            clearErrorsLater(form);
        },
        onFinish: (): void => {
            setTimeout(() => {
                disabled.value = false;
            }, 4000);
        },
    });
};
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col overflow-hidden rounded-xl bg-canvas p-4 text-ink md:p-6"
    >
        <div class="flex min-h-0 flex-1 flex-col">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-base font-semibold text-ink">
                        {{ t('admin.pricing_details.create.title') }}
                    </h1>
                    <p class="mt-2 text-sm text-shade-300">
                        {{ t('admin.pricing_details.create.description') }}
                    </p>
                </div>
                <BackToIndexButton :url="PricingDetailController.index.url()" />
            </div>

            <form
                class="mt-8 flex min-h-0 flex-1 flex-col"
                @submit.prevent="submit"
            >
                <div
                    class="min-h-0 flex-1 space-y-8 overflow-auto pr-3 pb-8 md:pr-4"
                >
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <SearchTextInput
                                id="property"
                                :label="t('admin.fields.property')"
                                v-model="form.property"
                                :options="properties"
                                :placeholder="
                                    t('admin.placeholders.select_property')
                                "
                            />
                            <div
                                v-if="form.errors.property"
                                class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                            >
                                {{ form.errors.property }}
                            </div>
                        </div>
                        <div>
                            <DropdownInput
                                id="category"
                                :label="t('admin.fields.category')"
                                v-model="form.category"
                                :options="categories"
                                :placeholder="
                                    t('admin.placeholders.select_category')
                                "
                            />
                            <div
                                v-if="form.errors.category"
                                class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                            >
                                {{ form.errors.category }}
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-sm font-semibold">
                                {{ t('admin.pricing_details.create.list') }}
                            </h2>
                            <div class="flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    @click="addPricingDetail"
                                    :disabled="form.processing"
                                    :class="[
                                        'rounded-md px-3 py-2 text-sm font-semibold text-white',
                                        form.processing
                                            ? 'cursor-not-allowed bg-indigo-600 opacity-50'
                                            : 'bg-indigo-600 hover:bg-indigo-500',
                                    ]"
                                >
                                    {{ t('shared.actions.add') }}
                                </button>
                                <button
                                    type="button"
                                    @click="removeAllPricingDetails"
                                    :disabled="
                                        form.processing ||
                                        form.pricingDetails.length === 0
                                    "
                                    :class="[
                                        'rounded-md px-3 py-2 text-sm font-semibold text-white',
                                        form.processing ||
                                        form.pricingDetails.length === 0
                                            ? 'cursor-not-allowed bg-red-800 opacity-50'
                                            : 'bg-red-800 hover:bg-red-700',
                                    ]"
                                >
                                    {{ t('shared.actions.remove_all') }}
                                </button>
                            </div>
                        </div>

                        <div
                            v-if="form.errors.pricingDetails"
                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.pricingDetails }}
                        </div>

                        <div class="mt-4 space-y-6">
                            <div
                                v-for="(detail, index) in form.pricingDetails"
                                :key="`pricing-detail-${index}`"
                                class="flex flex-col rounded-lg border border-ink/10 p-4 md:relative"
                            >
                                <button
                                    type="button"
                                    @click="removePricingDetail(index)"
                                    :disabled="form.processing"
                                    :class="[
                                        'mb-3 self-end rounded-md px-3 py-2 text-sm font-semibold md:absolute md:top-4 md:right-4 md:mb-0',
                                        form.processing
                                            ? 'cursor-not-allowed bg-red-600 text-white opacity-50'
                                            : 'bg-red-600 text-white hover:bg-red-500',
                                    ]"
                                >
                                    {{ t('shared.actions.remove') }}
                                </button>
                                <div
                                    class="grid grid-cols-1 gap-4 md:grid-cols-3"
                                >
                                    <div>
                                        <TextInput
                                            :id="`pricing-name-${index}`"
                                            :label="t('admin.fields.name')"
                                            v-model="detail.name"
                                            type="text"
                                            :placeholder="
                                                t(
                                                    'admin.placeholders.enter_name',
                                                )
                                            "
                                        />
                                        <div
                                            v-if="
                                                form.errors[
                                                    `pricingDetails.${index}.name`
                                                ]
                                            "
                                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                        >
                                            {{
                                                form.errors[
                                                    `pricingDetails.${index}.name`
                                                ]
                                            }}
                                        </div>
                                    </div>
                                    <div>
                                        <NumericInput
                                            :id="`pricing-price-${index}`"
                                            :label="t('admin.fields.price')"
                                            v-model="detail.price"
                                            placeholder="0"
                                            :accept-negative-numbers="false"
                                        />
                                        <div
                                            v-if="
                                                form.errors[
                                                    `pricingDetails.${index}.price`
                                                ]
                                            "
                                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                        >
                                            {{
                                                form.errors[
                                                    `pricingDetails.${index}.price`
                                                ]
                                            }}
                                        </div>
                                    </div>
                                    <div class="md:col-span-3">
                                        <TextAreaInput
                                            :id="`pricing-description-${index}`"
                                            :label="
                                                t('admin.fields.description')
                                            "
                                            v-model="detail.description"
                                            :rows="3"
                                            :placeholder="
                                                t(
                                                    'admin.placeholders.enter_description',
                                                )
                                            "
                                        />
                                        <div
                                            v-if="
                                                form.errors[
                                                    `pricingDetails.${index}.description`
                                                ]
                                            "
                                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                        >
                                            {{
                                                form.errors[
                                                    `pricingDetails.${index}.description`
                                                ]
                                            }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                v-if="form.pricingDetails.length === 0"
                                class="text-sm text-shade-400"
                            >
                                {{ t('admin.pricing_details.create.empty') }}
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="mt-8 flex shrink-0 justify-end gap-3 border-t border-ink/10 pt-8"
                >
                    <button
                        type="submit"
                        :disabled="form.processing || disabled"
                        :class="[
                            'rounded-md px-4 py-2 text-sm font-semibold',
                            form.processing || disabled
                                ? 'cursor-not-allowed bg-purple-600 text-white opacity-50'
                                : 'bg-purple-600 text-white hover:bg-purple-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500',
                        ]"
                    >
                        <span v-if="form.processing">{{
                            t('shared.actions.saving')
                        }}</span>
                        <span v-else-if="disabled">{{
                            t('shared.actions.please_wait')
                        }}</span>
                        <span v-else>{{ t('shared.actions.save') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
