<script setup lang="ts">
import {
    EyeIcon,
    PencilSquareIcon,
    TrashIcon,
} from '@heroicons/vue/24/outline';
import { Link, router } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';

import { resourceLabels } from '@/lib/resourceLabels';
import { t } from '@/lib/translations';
import type { ResourceEnum } from '@/types/admin/enums/ResourceEnum';

const {
    deleteUrl,
    resource,
    deleteConfirmationMessage,
}: {
    deleteUrl: string;
    resource: ResourceEnum;
    deleteConfirmationMessage?: string | undefined;
} = defineProps<{
    showUrl?: string;
    editUrl?: string;
    deleteUrl: string;
    resource: ResourceEnum;
    deleteConfirmationMessage?: string;
}>();

const deleteRecord = (): void => {
    const message: string =
        deleteConfirmationMessage ?? t('shared.table.confirm_delete');

    if (!confirm(message)) {
        return;
    }

    router.delete(deleteUrl, {
        preserveScroll: true,
        onSuccess: (): void => {
            toast.success(t(resourceLabels[resource].deleted));
        },
    });
};
</script>

<template>
    <td class="w-0 px-4 py-5 text-left text-sm font-medium whitespace-nowrap">
        <div class="flex items-center gap-3">
            <Link
                v-if="showUrl"
                prefetch
                :title="t(resourceLabels[resource].show)"
                :href="showUrl"
                class="text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300"
            >
                <EyeIcon class="size-6" aria-hidden="true" />
            </Link>
            <Link
                v-if="editUrl"
                prefetch
                :href="editUrl"
                :title="t(resourceLabels[resource].edit)"
                class="text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300"
            >
                <PencilSquareIcon class="size-6" aria-hidden="true" />
            </Link>
            <slot />
            <button
                v-if="deleteUrl"
                :title="t(resourceLabels[resource].delete)"
                type="button"
                class="text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300"
                @click="deleteRecord()"
            >
                <TrashIcon class="size-5" aria-hidden="true" />
            </button>
        </div>
    </td>
</template>
