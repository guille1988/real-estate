<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

import PropertyController from '@/actions/App/Http/Controllers/Admin/PropertyController';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import CheckboxInput from '@/components/shared/inputs/CheckboxInput.vue';
import DropdownInput from '@/components/shared/inputs/DropdownInput.vue';
import NumericInput from '@/components/shared/inputs/NumericInput.vue';
import TextAreaInput from '@/components/shared/inputs/TextAreaInput.vue';
import TextInput from '@/components/shared/inputs/TextInput.vue';
import { clearErrorsLater, displayFormErrors } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import type { EditPropertyInterface } from '@/types/admin/interfaces/EditPropertyInterface';
import type { UpdatePropertyInterface } from '@/types/admin/interfaces/UpdatePropertyInterface';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import type { ErrorInterface } from '@/types/app/interfaces/ErrorInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const { property }: { property: EditPropertyInterface } = defineProps<{
    property: EditPropertyInterface;
    locations: OptionInterface<PropertyLocationEnum>[];
    types: OptionInterface<PropertyTypeEnum>[];
}>();

const disabled: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<UpdatePropertyInterface> =
    useForm<UpdatePropertyInterface>({
        caption: property.caption,
        title: property.title,
        description: property.description,
        address: property.address,
        type: property.type,
        location: property.location,
        bathrooms: property.bathrooms,
        bedrooms: property.bedrooms,
        area: property.area,
        price: property.price,
        isFeatured: property.isFeatured,
    });

const submit = (): void => {
    if (form.processing || disabled.value) {
        return;
    }

    disabled.value = true;

    form.patch(PropertyController.update.url(property.uuid), {
        preserveScroll: true,
        onSuccess: (): void => {
            toast.success(t('admin.properties.edit.updated'));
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
                        {{ t('admin.properties.edit.title') }}
                    </h1>
                    <p class="mt-2 text-sm text-shade-300">
                        {{ t('admin.properties.edit.description') }}
                    </p>
                </div>
                <BackToIndexButton :url="PropertyController.index.url()" />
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
                            <TextInput
                                id="title"
                                :label="t('admin.fields.title')"
                                v-model="form.title"
                                type="text"
                                :placeholder="
                                    t('admin.placeholders.property_title')
                                "
                            />
                            <div
                                v-if="form.errors.title"
                                class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                            >
                                {{ form.errors.title }}
                            </div>
                        </div>
                        <div>
                            <DropdownInput
                                id="location"
                                :label="t('admin.fields.location')"
                                v-model="form.location"
                                :options="locations"
                                :placeholder="
                                    t('admin.placeholders.select_location')
                                "
                            />
                            <div
                                v-if="form.errors.location"
                                class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                            >
                                {{ form.errors.location }}
                            </div>
                        </div>
                        <div>
                            <TextInput
                                id="caption"
                                :label="t('admin.fields.caption')"
                                v-model="form.caption"
                                type="text"
                                :placeholder="
                                    t('admin.placeholders.short_caption')
                                "
                            />
                            <div
                                v-if="form.errors.caption"
                                class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                            >
                                {{ form.errors.caption }}
                            </div>
                        </div>
                        <div>
                            <DropdownInput
                                id="type"
                                :label="t('admin.fields.type')"
                                v-model="form.type"
                                :options="types"
                                :placeholder="
                                    t('admin.placeholders.select_type')
                                "
                            />
                            <div
                                v-if="form.errors.type"
                                class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                            >
                                {{ form.errors.type }}
                            </div>
                        </div>
                        <div>
                            <TextInput
                                id="address"
                                :label="t('admin.fields.address')"
                                v-model="form.address"
                                type="text"
                                :placeholder="
                                    t('admin.placeholders.street_city_state')
                                "
                            />
                            <div
                                v-if="form.errors.address"
                                class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                            >
                                {{ form.errors.address }}
                            </div>
                        </div>
                        <div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <NumericInput
                                        id="bathrooms"
                                        :label="t('admin.fields.bathrooms')"
                                        v-model="form.bathrooms"
                                        placeholder="0"
                                        :accept-negative-numbers="false"
                                    />
                                    <div
                                        v-if="form.errors.bathrooms"
                                        class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                    >
                                        {{ form.errors.bathrooms }}
                                    </div>
                                </div>
                                <div>
                                    <NumericInput
                                        id="bedrooms"
                                        :label="t('admin.fields.bedrooms')"
                                        v-model="form.bedrooms"
                                        placeholder="0"
                                        :accept-negative-numbers="false"
                                    />
                                    <div
                                        v-if="form.errors.bedrooms"
                                        class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                    >
                                        {{ form.errors.bedrooms }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <CheckboxInput
                                id="isFeatured"
                                :label="t('admin.fields.is_featured')"
                                v-model="form.isFeatured"
                                text-class="text-sm ml-1"
                                :icon="true"
                            />
                        </div>
                        <div class="md:col-start-2">
                            <div class="grid grid-cols-2 gap-4">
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
                                <div>
                                    <NumericInput
                                        id="area"
                                        :label="t('admin.fields.area_sq_ft')"
                                        v-model="form.area"
                                        placeholder="0"
                                        :accept-negative-numbers="false"
                                    />
                                    <div
                                        v-if="form.errors.area"
                                        class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                    >
                                        {{ form.errors.area }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <TextAreaInput
                                id="description"
                                :label="t('admin.fields.description')"
                                v-model="form.description"
                                :rows="5"
                                :placeholder="
                                    t('admin.placeholders.describe_property')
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
    </div>
</template>
