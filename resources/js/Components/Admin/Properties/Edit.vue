<template>
    <div
        class="flex h-full min-h-0 w-full flex-col overflow-hidden rounded-xl bg-black p-4 text-white md:p-6"
    >
        <div class="flex min-h-0 flex-1 flex-col">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-base font-semibold text-white">
                        Edit Property
                    </h1>
                    <p class="mt-2 text-sm text-gray-300">Edit a property</p>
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
                                label="Title"
                                v-model="form.title"
                                type="text"
                                placeholder="Property title"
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
                                label="Location"
                                v-model="form.location"
                                :options="locations"
                                placeholder="Select location"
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
                                label="Caption"
                                v-model="form.caption"
                                type="text"
                                placeholder="Short caption"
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
                                label="Type"
                                v-model="form.type"
                                :options="types"
                                placeholder="Select type"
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
                                label="Address"
                                v-model="form.address"
                                type="text"
                                placeholder="Street, City, State"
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
                                        label="Bathrooms"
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
                                        label="Bedrooms"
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
                                label="Is Featured?"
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
                                        label="Price (USD)"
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
                                        label="Area (sq ft)"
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
                                label="Description"
                                v-model="form.description"
                                :rows="5"
                                placeholder="Describe the property"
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
                    class="mt-8 flex shrink-0 items-center justify-end gap-3 border-t border-white/10 pt-8"
                >
                    <button
                        type="submit"
                        :disabled="form.processing || disabled"
                        :class="[
                            'rounded-md px-4 py-2 text-sm font-semibold',
                            form.processing || disabled
                                ? 'cursor-not-allowed bg-purple-500 text-white opacity-50'
                                : 'bg-purple-500 text-white hover:bg-purple-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500',
                        ]"
                    >
                        <span v-if="form.processing">Saving...</span>
                        <span v-else-if="disabled">Please wait...</span>
                        <span v-else>Save</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

import BackToIndexButton from '@/Components/Shared/Buttons/BackToIndexButton.vue';
import CheckboxInput from '@/Components/Shared/Inputs/CheckboxInput.vue';
import DropdownInput from '@/Components/Shared/Inputs/DropdownInput.vue';
import NumericInput from '@/Components/Shared/Inputs/NumericInput.vue';
import TextAreaInput from '@/Components/Shared/Inputs/TextAreaInput.vue';
import TextInput from '@/Components/Shared/Inputs/TextInput.vue';
import { clearErrorsLater, displayFormErrors } from '@/Lib/errorHandling';
import PropertyController from '@/Routes/actions/App/Http/Controllers/Admin/PropertyController';
import type { EditPropertyInterface } from '@/Types/Admin/Interfaces/EditPropertyInterface';
import type { UpdatePropertyInterface } from '@/Types/Admin/Interfaces/UpdatePropertyInterface';
import type { PropertyLocationEnum } from '@/Types/App/Enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/Types/App/Enums/PropertyTypeEnum';
import type { ErrorInterface } from '@/Types/App/Interfaces/ErrorInterface';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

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
            toast.success('Property updated successfully.');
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
