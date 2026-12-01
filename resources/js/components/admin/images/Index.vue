<script setup lang="ts">
import { StarIcon } from '@heroicons/vue/24/outline';
import { StarIcon as StarIconSolid } from '@heroicons/vue/24/solid';
import { Link, router } from '@inertiajs/vue3';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import { toast } from 'vue3-toastify';

import ImageBulkDestroyController from '@/actions/App/Http/Controllers/Admin/ImageBulkDestroyController';
import ImageController from '@/actions/App/Http/Controllers/Admin/ImageController';
import ImageMarkAsDefaultController from '@/actions/App/Http/Controllers/Admin/ImageMarkAsDefaultController';
import Actions from '@/components/shared/tables/fields/Actions.vue';
import ImageWithText from '@/components/shared/tables/fields/ImageWithText.vue';
import Text from '@/components/shared/tables/fields/Text.vue';
import FilterHandler from '@/components/shared/tables/filter-handler/FilterHandler.vue';
import Pagination from '@/components/shared/tables/Pagination.vue';
import ResetFilters from '@/components/shared/tables/ResetFilters.vue';
import SearchBar from '@/components/shared/tables/SearchBar.vue';
import TableHeader from '@/components/shared/tables/TableHeader.vue';
import { useTableSelection } from '@/composables/useTableSelection';
import { t } from '@/lib/translations';
import { yesNoOptions } from '@/lib/yesNoOptions';
import { ResourceEnum } from '@/types/admin/enums/ResourceEnum';
import type { IndexImageInterface } from '@/types/admin/interfaces/IndexImageInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    images,
}: {
    images: PaginatedInterface<IndexImageInterface>;
} = defineProps<{
    images: PaginatedInterface<IndexImageInterface>;
}>();

const filters: ComputedRef<Record<string, OptionInterface<number | string>[]>> =
    computed((): Record<string, OptionInterface<number | string>[]> => ({
        isDefault: yesNoOptions(),
    }));

const showPagination = (): boolean => images.lastPage > 1;

const {
    selected,
    isSelected,
    toggleSelection,
    allOnPageSelected,
    toggleSelectAll,
    bulkDelete,
}: TableSelectionInterface = useTableSelection(
    (): { uuid: string }[] => images.data,
    {
        bulkDestroyUrl: ImageBulkDestroyController.url(),
        confirmation: 'admin.images.index.confirm_bulk_delete',
        success: 'admin.images.index.bulk_deleted',
    },
);

const markAsDefault = (uuid: string): void => {
    router.patch(
        ImageMarkAsDefaultController.url(uuid),
        {},
        {
            preserveScroll: true,
            onSuccess: (): void => {
                toast.success(t('admin.images.index.marked_as_default'));
            },
        },
    );
};
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.images.index.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.images.index.description') }}
                </p>
            </div>
            <div class="mt-4 sm:mt-0 sm:flex-1 sm:px-6">
                <div
                    class="mx-auto w-full max-w-xl sm:max-w-md md:max-w-lg lg:max-w-xl"
                >
                    <SearchBar />
                </div>
            </div>
            <div class="mt-4 sm:mt-0 sm:flex-none">
                <div class="flex items-center gap-3">
                    <ResetFilters />
                    <FilterHandler :filters="filters" />

                    <button
                        v-if="selected.size > 0"
                        type="button"
                        @click="bulkDelete"
                        class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500"
                        :title="
                            t('shared.table.delete_selected', {
                                count: selected.size,
                            })
                        "
                    >
                        {{
                            t('shared.table.delete_selected', {
                                count: selected.size,
                            })
                        }}
                    </button>

                    <Link
                        prefetch
                        :href="ImageController.create.url()"
                        class="block rounded-md bg-purple-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-purple-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
                    >
                        {{ t('admin.images.index.add') }}
                    </Link>
                </div>
            </div>
        </div>
        <div class="mt-8 flex min-h-0 flex-1 flex-col">
            <div class="min-h-0 flex-1 overflow-auto">
                <div class="inline-block min-w-full py-2 align-middle">
                    <table
                        class="relative min-w-full table-fixed divide-y divide-ink/15"
                    >
                        <thead>
                            <tr>
                                <th scope="col" class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :checked="allOnPageSelected"
                                        @change="toggleSelectAll"
                                        class="h-4 w-4 rounded border-shade-600 bg-shade-800 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                                        :aria-label="
                                            t('shared.table.select_all')
                                        "
                                    />
                                </th>
                                <TableHeader
                                    :label="t('admin.columns.property')"
                                    column="property"
                                    :sort="false"
                                />
                                <TableHeader
                                    :label="t('admin.columns.created_at')"
                                    column="createdAt"
                                />
                                <TableHeader
                                    :label="t('admin.columns.updated_at')"
                                    column="updatedAt"
                                />
                                <TableHeader
                                    :label="t('admin.columns.actions')"
                                    column="actions"
                                    :sort="false"
                                />
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-ink/10 bg-shade-900">
                            <tr v-for="image in images.data" :key="image.uuid">
                                <td class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :value="image.uuid"
                                        :checked="isSelected(image.uuid)"
                                        @change="toggleSelection(image.uuid)"
                                        class="h-4 w-4 rounded border-shade-600 bg-shade-800 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                                        :aria-label="
                                            t('shared.table.select_row', {
                                                name: image.property,
                                            })
                                        "
                                    />
                                </td>
                                <ImageWithText
                                    :image="image.lowQualityUrl"
                                    :preview="image.highQualityUrl"
                                    :text="image.property"
                                >
                                    <template #badge>
                                        <span
                                            v-if="image.isDefault"
                                            class="inline-flex items-center rounded-md bg-red-100 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-red-700 uppercase ring-1 ring-red-500/50 ring-inset dark:bg-red-900/30 dark:text-red-400"
                                        >
                                            {{
                                                t('admin.images.index.default')
                                            }}
                                        </span>
                                    </template>
                                </ImageWithText>
                                <Text
                                    :text="
                                        image.createdAt ??
                                        t('shared.table.not_available')
                                    "
                                />
                                <Text
                                    :text="
                                        image.updatedAt ??
                                        t('shared.table.not_available')
                                    "
                                />
                                <Actions
                                    :delete-url="
                                        ImageController.destroy.url(image.uuid)
                                    "
                                    :resource="ResourceEnum.Image"
                                >
                                    <span
                                        v-if="image.isDefault"
                                        :title="
                                            t(
                                                'admin.images.index.default_image',
                                            )
                                        "
                                        class="text-yellow-600 dark:text-yellow-400"
                                    >
                                        <StarIconSolid
                                            class="size-6"
                                            aria-hidden="true"
                                        />
                                    </span>
                                    <button
                                        v-else
                                        type="button"
                                        :title="
                                            t(
                                                'admin.images.index.mark_as_default',
                                            )
                                        "
                                        class="text-purple-600 hover:text-yellow-700 dark:text-purple-400 dark:hover:text-yellow-300"
                                        @click="markAsDefault(image.uuid)"
                                    >
                                        <StarIcon
                                            class="size-6"
                                            aria-hidden="true"
                                        />
                                    </button>
                                </Actions>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <Pagination
            v-if="showPagination()"
            class="shrink-0"
            :total="images.total"
            :from="images.from"
            :to="images.to"
            :links="images.links"
            :prev-page-url="images.prevPageUrl"
            :next-page-url="images.nextPageUrl"
        />
    </div>
</template>
