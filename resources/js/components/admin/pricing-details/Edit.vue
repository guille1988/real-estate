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
import type { EditPricingDetailInterface } from '@/types/admin/interfaces/EditPricingDetailInterface';
import type { UpdatePricingDetailInterface } from '@/types/admin/interfaces/UpdatePricingDetailInterface';
import type { ErrorInterface } from '@/types/app/interfaces/ErrorInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const { pricingDetail }: { pricingDetail: EditPricingDetailInterface } =
    defineProps<{
        pricingDetail: EditPricingDetailInterface;
        categories: OptionInterface<PricingDetailCategoryEnum>[];
        properties: OptionInterface<number | string>[];
    }>();

const disabled: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<UpdatePricingDetailInterface> =
    useForm<UpdatePricingDetailInterface>({
        name: pricingDetail.name,
        category: pricingDetail.category,
        description: pricingDetail.description,
        price: pricingDetail.price,
        property: pricingDetail.property,
    });

const submit = (): void => {
    if (form.processing || disabled.value) {
        return;
    }

    disabled.value = true;

    form.patch(PricingDetailController.update.url(pricingDetail.uuid), {
        preserveScroll: true,
        onSuccess: (): void => {
            toast.success(t('admin.pricing_details.edit.updated'));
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
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.pricing_details.edit.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.pricing_details.edit.description') }}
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
                        <TextInput
                            id="name"
                            :label="t('admin.fields.name')"
                            v-model="form.name"
                            type="text"
                            :placeholder="
                                t('admin.placeholders.pricing_detail_name')
                            "
                        />
                        <div
                            v-if="form.errors.name"
                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.name }}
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
                    <div>
                        <NumericInput
                            id="price"
                            :label="t('admin.fields.price_usd')"
                            v-model="form.price"
                            placeholder="0"
                            :accept-negative-numbers="false"
                        />
                        <div
                            v-if="form.errors.price"
                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.price }}
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <TextAreaInput
                            id="description"
                            :label="t('admin.fields.description')"
                            v-model="form.description"
                            :rows="5"
                            :placeholder="
                                t('admin.placeholders.describe_pricing_detail')
                            "
                        />
                        <div
                            v-if="form.errors.description"
                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.description }}
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="mt-8 flex shrink-0 items-center justify-end gap-3 border-t border-ink/10 pt-8"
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
</template>
