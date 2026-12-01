<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

import AmenityController from '@/actions/App/Http/Controllers/Admin/AmenityController';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import SearchTextInput from '@/components/shared/inputs/SearchTextInput.vue';
import TextAreaInput from '@/components/shared/inputs/TextAreaInput.vue';
import { clearErrorsLater, displayFormErrors } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import type { EditAmenityInterface } from '@/types/admin/interfaces/EditAmenityInterface';
import type { UpdateAmenityInterface } from '@/types/admin/interfaces/UpdateAmenityInterface';
import type { ErrorInterface } from '@/types/app/interfaces/ErrorInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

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
            toast.success(t('admin.amenities.edit.updated'));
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
                    {{ t('admin.amenities.edit.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.amenities.edit.description') }}
                </p>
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
