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
import type { StoreAmenityInterface } from '@/types/admin/interfaces/StoreAmenityInterface';
import type { ErrorInterface } from '@/types/app/interfaces/ErrorInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    properties: OptionInterface<number | string>[];
}>();

const disabled: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<StoreAmenityInterface> = useForm<StoreAmenityInterface>(
    {
        property: null,
        amenities: [],
    },
);

const addAmenity = (): void => {
    if (form.processing) {
        return;
    }
    form.amenities.push({ description: '' });
};

const removeAmenity = (index: number): void => {
    if (form.processing) {
        return;
    }
    const confirmed: boolean = confirm(
        t('admin.amenities.create.confirm_remove'),
    );
    if (!confirmed) {
        return;
    }
    form.amenities.splice(index, 1);
};

const removeAllAmenities = (): void => {
    if (form.processing || form.amenities.length === 0) {
        return;
    }
    const confirmed: boolean = confirm(
        t('admin.amenities.create.confirm_remove_all'),
    );
    if (!confirmed) {
        return;
    }
    form.amenities.splice(0, form.amenities.length);
    form.clearErrors();
};

const submit = (): void => {
    if (form.processing || disabled.value) {
        return;
    }

    disabled.value = true;

    form.post(AmenityController.store.url(), {
        preserveScroll: true,
        onSuccess: (): void => {
            form.reset();
            toast.success(t('admin.amenities.create.created'));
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
                        {{ t('admin.amenities.create.title') }}
                    </h1>
                    <p class="mt-2 text-sm text-shade-300">
                        {{ t('admin.amenities.create.description') }}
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
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-sm font-semibold">
                                {{ t('admin.amenities.create.list') }}
                            </h2>
                            <div class="flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    @click="addAmenity"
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
                                    @click="removeAllAmenities"
                                    :disabled="
                                        form.processing ||
                                        form.amenities.length === 0
                                    "
                                    :class="[
                                        'rounded-md px-3 py-2 text-sm font-semibold text-white',
                                        form.processing ||
                                        form.amenities.length === 0
                                            ? 'cursor-not-allowed bg-red-800 opacity-50'
                                            : 'bg-red-800 hover:bg-red-700',
                                    ]"
                                >
                                    {{ t('shared.actions.remove_all') }}
                                </button>
                            </div>
                        </div>

                        <div
                            v-if="form.errors.amenities"
                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.amenities }}
                        </div>

                        <div class="mt-4 space-y-6">
                            <div
                                v-for="(amenity, index) in form.amenities"
                                :key="`amenity-${index}`"
                                class="flex flex-col rounded-lg border border-ink/10 p-4 md:grid md:grid-cols-[1fr_auto] md:items-start md:gap-4"
                            >
                                <button
                                    type="button"
                                    @click="removeAmenity(index)"
                                    :disabled="form.processing"
                                    :class="[
                                        'mb-3 self-end rounded-md px-3 py-2 text-sm font-semibold md:col-start-2 md:col-end-3 md:mt-[22px] md:mb-0 md:self-start md:justify-self-end',
                                        form.processing
                                            ? 'cursor-not-allowed bg-red-600 text-white opacity-50'
                                            : 'bg-red-600 text-white hover:bg-red-500',
                                    ]"
                                >
                                    {{ t('shared.actions.remove') }}
                                </button>
                                <div
                                    class="grid grid-cols-1 gap-4 md:col-start-1 md:col-end-2"
                                >
                                    <div>
                                        <TextAreaInput
                                            :id="`amenity-description-${index}`"
                                            :label="
                                                t('admin.fields.description')
                                            "
                                            v-model="amenity.description"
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
                                                    `amenities.${index}.description`
                                                ]
                                            "
                                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                        >
                                            {{
                                                form.errors[
                                                    `amenities.${index}.description`
                                                ]
                                            }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                v-if="form.amenities.length === 0"
                                class="text-sm text-shade-400"
                            >
                                {{ t('admin.amenities.create.empty') }}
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
