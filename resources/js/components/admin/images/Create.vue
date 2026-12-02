<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { onBeforeUnmount, ref, watch } from 'vue';
import { toast } from 'vue3-toastify';

import ImageController from '@/actions/App/Http/Controllers/Admin/ImageController';
import BackToIndexButton from '@/components/shared/buttons/BackToIndexButton.vue';
import CheckboxInput from '@/components/shared/inputs/CheckboxInput.vue';
import ImageInput from '@/components/shared/inputs/ImageInput.vue';
import SearchTextInput from '@/components/shared/inputs/SearchTextInput.vue';
import Modal from '@/components/shared/modals/Modal.vue';
import { clearErrorsLater, displayFormErrors } from '@/lib/errorHandling';
import { t } from '@/lib/translations';
import type { StoreImageInterface } from '@/types/admin/interfaces/StoreImageInterface';
import type { ErrorInterface } from '@/types/app/interfaces/ErrorInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

defineProps<{
    properties: OptionInterface<number | string>[];
}>();

const disabled: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<StoreImageInterface> = useForm<StoreImageInterface>({
    property: null,
    images: [],
});

const multiFileInput: Ref<HTMLInputElement | null> = ref(null);

const openMultiImagePicker = (): void => {
    multiFileInput.value?.click();
};

const onMultiFiles = (event: Event): void => {
    const input = event.target as HTMLInputElement;

    if (!input.files || input.files.length === 0) {
        return;
    }

    Array.from(input.files).forEach((file: File) => {
        form.images.push({ file, isDefault: false });
    });

    input.value = '';
};

// A property has one main photo: marking one unmarks the others.
const markAsDefault = (index: number, isDefault: boolean): void => {
    form.images.forEach((image, position: number): void => {
        image.isDefault = isDefault && position === index;
    });
};

const removeImage = (index: number): void => {
    if (form.processing) {
        return;
    }

    const confirmed: boolean = confirm(t('admin.images.create.confirm_remove'));

    if (!confirmed) {
        return;
    }

    form.images.splice(index, 1);
};

const removeAllImages = (): void => {
    if (form.processing || form.images.length === 0) {
        return;
    }

    const confirmed: boolean = confirm(
        t('admin.images.create.confirm_remove_all'),
    );

    if (!confirmed) {
        return;
    }

    if (isPreviewOpen.value) {
        isPreviewOpen.value = false;
    }
    if (previewObjectUrl.value) {
        URL.revokeObjectURL(previewObjectUrl.value);
        previewObjectUrl.value = null;
    }
    previewSrc.value = null;

    form.images.splice(0, form.images.length);

    if (multiFileInput.value) {
        multiFileInput.value.value = '';
    }

    form.clearErrors();
};

const isPreviewOpen: Ref<boolean> = ref<boolean>(false);
const previewSrc: Ref<string | null> = ref<string | null>(null);
const previewObjectUrl: Ref<string | null> = ref<string | null>(null);

const openPreviewFromIndex = (index: number): void => {
    const image:
        | {
              file: File | string | null;
          }
        | undefined = form.images[index] as
        | { file: File | string | null }
        | undefined;

    if (!image || !image.file) {
        return;
    }

    if (previewObjectUrl.value) {
        URL.revokeObjectURL(previewObjectUrl.value);
        previewObjectUrl.value = null;
    }

    if (image.file instanceof File) {
        previewObjectUrl.value = URL.createObjectURL(image.file);
        previewSrc.value = previewObjectUrl.value;
    } else {
        previewSrc.value = image.file;
    }

    isPreviewOpen.value = !!previewSrc.value;
};

const submit = (): void => {
    if (form.processing || disabled.value) {
        return;
    }

    disabled.value = true;

    form.post(ImageController.store.url(), {
        preserveScroll: true,
        onSuccess: (): void => {
            form.reset();
            toast.success(t('admin.images.create.created'));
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

watch(
    (): boolean => isPreviewOpen.value,
    (open: boolean): void => {
        if (!open && previewObjectUrl.value) {
            URL.revokeObjectURL(previewObjectUrl.value);
            previewObjectUrl.value = null;
        }
    },
);

onBeforeUnmount((): void => {
    if (previewObjectUrl.value) {
        URL.revokeObjectURL(previewObjectUrl.value);
        previewObjectUrl.value = null;
    }
});
</script>

<template>
    <div
        class="flex h-full min-h-0 w-full flex-col overflow-hidden rounded-xl bg-canvas p-4 text-ink md:p-6"
    >
        <div class="flex min-h-0 flex-1 flex-col">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-base font-semibold text-ink">
                        {{ t('admin.images.create.title') }}
                    </h1>
                    <p class="mt-2 text-sm text-shade-300">
                        {{ t('admin.images.create.description') }}
                    </p>
                </div>
                <BackToIndexButton :url="ImageController.index.url()" />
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

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-base font-semibold text-ink">
                                {{ t('admin.images.create.list') }}
                            </h2>
                            <div>
                                <input
                                    ref="multiFileInput"
                                    type="file"
                                    class="hidden"
                                    multiple
                                    accept="image/*"
                                    @change="onMultiFiles"
                                />
                                <button
                                    type="button"
                                    @click="openMultiImagePicker"
                                    :disabled="form.processing"
                                    :class="[
                                        'rounded-md px-3 py-2 text-sm font-semibold',
                                        form.processing
                                            ? 'cursor-not-allowed bg-green-700 text-white opacity-50'
                                            : 'bg-green-700 text-white hover:bg-green-600',
                                    ]"
                                >
                                    {{ t('admin.images.create.add') }}
                                </button>
                                <button
                                    type="button"
                                    @click="removeAllImages"
                                    :disabled="
                                        form.processing ||
                                        form.images.length === 0
                                    "
                                    :class="[
                                        'ml-2 rounded-md px-3 py-2 text-sm font-semibold',
                                        form.processing ||
                                        form.images.length === 0
                                            ? 'cursor-not-allowed bg-red-800 text-white opacity-50'
                                            : 'bg-red-800 text-white hover:bg-red-700',
                                    ]"
                                >
                                    {{ t('shared.actions.remove_all') }}
                                </button>
                            </div>
                        </div>
                        <div
                            v-if="form.errors.images"
                            class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.images }}
                        </div>
                        <div class="space-y-6">
                            <div
                                v-for="(image, index) in form.images"
                                :key="`image-${index}`"
                                class="rounded-lg border border-ink/10 p-4"
                            >
                                <div class="flex items-center gap-6">
                                    <div class="w-48 shrink-0">
                                        <ImageInput
                                            :id="`image-file-${index}`"
                                            :label="t('admin.fields.image')"
                                            v-model="image.file"
                                            :default-image="null"
                                            :alt="
                                                t('admin.images.create.preview')
                                            "
                                            :button-text="
                                                t('admin.images.create.select')
                                            "
                                            :circle="false"
                                        />
                                        <div v-if="image.file" class="mt-2">
                                            <button
                                                type="button"
                                                class="rounded-md bg-indigo-600 px-2 py-1 text-xs font-semibold text-white hover:bg-indigo-400"
                                                @click="
                                                    openPreviewFromIndex(index)
                                                "
                                            >
                                                {{
                                                    t(
                                                        'admin.images.create.preview',
                                                    )
                                                }}
                                            </button>
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-1 items-center justify-end gap-8"
                                    >
                                        <CheckboxInput
                                            :id="`image-default-${index}`"
                                            :label="t('admin.fields.default')"
                                            :model-value="image.isDefault"
                                            :icon="true"
                                            @update:model-value="
                                                markAsDefault(
                                                    index,
                                                    $event === true,
                                                )
                                            "
                                        />
                                        <button
                                            type="button"
                                            @click="removeImage(index)"
                                            :disabled="form.processing"
                                            :class="[
                                                'rounded-md px-3 py-2 text-sm font-semibold',
                                                form.processing
                                                    ? 'cursor-not-allowed bg-red-600 text-white opacity-50'
                                                    : 'bg-red-600 text-white hover:bg-red-500',
                                            ]"
                                        >
                                            {{ t('shared.actions.remove') }}
                                        </button>
                                    </div>
                                </div>
                                <div
                                    v-if="form.errors[`images.${index}.file`]"
                                    class="mt-2 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                >
                                    {{ form.errors[`images.${index}.file`] }}
                                </div>
                                <div
                                    v-if="
                                        form.errors[
                                            `images.${index}.is_default`
                                        ]
                                    "
                                    class="mt-1 max-w-full text-sm wrap-break-word text-red-500 dark:text-red-400"
                                >
                                    {{
                                        form.errors[
                                            `images.${index}.is_default`
                                        ]
                                    }}
                                </div>
                            </div>
                            <div
                                v-if="form.images.length === 0"
                                class="text-sm text-shade-400"
                            >
                                {{ t('admin.images.create.empty') }}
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

                <Modal v-model="isPreviewOpen">
                    <div class="flex items-center justify-center">
                        <img
                            v-if="previewSrc"
                            :src="previewSrc"
                            :alt="t('admin.images.create.preview_image')"
                            class="max-h-[70vh] w-auto max-w-full rounded-md"
                        />
                    </div>
                </Modal>
            </form>
        </div>
    </div>
</template>
