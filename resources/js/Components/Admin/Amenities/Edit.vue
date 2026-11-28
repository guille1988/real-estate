<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-white">Edit Amenity</h1>
                <p class="mt-2 text-sm text-gray-300">Edit an amenity</p>
            </div>
            <BackToIndexButton :url="AmenityController.index.url()" />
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
                            label="Property"
                            v-model="form.property"
                            :options="properties"
                            placeholder="Select property"
                        />
                        <div
                            v-if="form.errors.property"
                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.property }}
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <TextAreaInput
                            id="description"
                            label="Description"
                            v-model="form.description"
                            :rows="5"
                            placeholder="Describe the pricing detail"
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
</template>

<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

import BackToIndexButton from '@/Components/Shared/Buttons/BackToIndexButton.vue';
import SearchTextInput from '@/Components/Shared/Inputs/SearchTextInput.vue';
import TextAreaInput from '@/Components/Shared/Inputs/TextAreaInput.vue';
import { clearErrorsLater, displayFormErrors } from '@/Lib/errorHandling';
import AmenityController from '@/Routes/actions/App/Http/Controllers/Admin/AmenityController';
import type { EditAmenityInterface } from '@/Types/Admin/Interfaces/EditAmenityInterface';
import type { UpdateAmenityInterface } from '@/Types/Admin/Interfaces/UpdateAmenityInterface';
import type { ErrorInterface } from '@/Types/App/Interfaces/ErrorInterface';
import type { OptionInterface } from '@/Types/App/Interfaces/OptionInterface';

const { amenity }: { amenity: EditAmenityInterface } = defineProps<{
    amenity: EditAmenityInterface;
    properties: OptionInterface<number | string>[];
}>();

const disabled: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<UpdateAmenityInterface> =
    useForm<UpdateAmenityInterface>({
        description: amenity.description,
        property: amenity.property,
    });

const submit = (): void => {
    if (form.processing || disabled.value) {
        return;
    }

    disabled.value = true;

    form.patch(AmenityController.update.url(amenity.uuid), {
        preserveScroll: true,
        onSuccess: (): void => {
            toast.success('Amenity updated successfully.');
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
