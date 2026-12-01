<script setup lang="ts">
import { ref, type Ref } from 'vue';

import Modal from '@/components/shared/modals/Modal.vue';
import NoPhoto from '@/components/shared/properties/NoPhoto.vue';
import { t } from '@/lib/translations';

// The image is shown small in the row; the preview is the same photo, large, in the modal.
defineProps<{
    image: string | null;
    preview: string | null;
    text: string;
}>();

const isPreviewOpen: Ref<boolean> = ref<boolean>(false);
const openPreview = (): void => {
    isPreviewOpen.value = true;
};
</script>

<template>
    <td class="px-4 py-5 text-sm whitespace-nowrap">
        <div class="flex items-center">
            <div class="size-11 shrink-0">
                <NoPhoto v-if="!image" compact class="size-11 rounded-full" />
                <button
                    v-else
                    type="button"
                    class="block"
                    @click="openPreview"
                    :aria-label="t('shared.table.view_larger_image')"
                >
                    <img
                        class="size-11 cursor-zoom-in rounded-full outline outline-ink/10"
                        :src="image"
                        :alt="text"
                    />
                </button>
            </div>
            <div class="ml-4">
                <div class="flex items-center gap-2">
                    <div class="font-medium text-ink">
                        {{ text }}
                    </div>
                    <slot name="badge" />
                </div>
            </div>
        </div>

        <Modal v-if="preview" v-model="isPreviewOpen">
            <div class="flex items-center justify-center">
                <img
                    :src="preview"
                    :alt="text"
                    class="max-h-[70vh] w-auto max-w-full rounded-md"
                />
            </div>
        </Modal>
    </td>
</template>
