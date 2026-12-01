<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

import AmenityBulkDestroyController from '@/actions/App/Http/Controllers/Admin/AmenityBulkDestroyController';
import AmenityController from '@/actions/App/Http/Controllers/Admin/AmenityController';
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
import { ResourceEnum } from '@/types/admin/enums/ResourceEnum';
import type { IndexAmenityInterface } from '@/types/admin/interfaces/IndexAmenityInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    amenities,
}: {
    amenities: PaginatedInterface<IndexAmenityInterface>;
} = defineProps<{
    amenities: PaginatedInterface<IndexAmenityInterface>;
}>();

const filters: Record<string, OptionInterface<number | string>[]> = {};

const showPagination = (): boolean => amenities.lastPage > 1;

const {
    selected,
    isSelected,
    toggleSelection,
    allOnPageSelected,
    toggleSelectAll,
    bulkDelete,
}: TableSelectionInterface = useTableSelection(
    (): { uuid: string }[] => amenities.data,
    {
        bulkDestroyUrl: AmenityBulkDestroyController.url(),
        confirmation: 'admin.amenities.index.confirm_bulk_delete',
        success: 'admin.amenities.index.bulk_deleted',
    },
);
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.amenities.index.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.amenities.index.description') }}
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
                        :href="AmenityController.create.url()"
                        class="block rounded-md bg-purple-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-purple-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
                    >
                        {{ t('admin.amenities.index.add') }}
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
                                    :label="t('admin.columns.description')"
                                    column="description"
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
                            <tr
                                v-for="amenity in amenities.data"
                                :key="amenity.uuid"
                            >
                                <td class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :value="amenity.uuid"
                                        :checked="isSelected(amenity.uuid)"
                                        @change="toggleSelection(amenity.uuid)"
                                        class="h-4 w-4 rounded border-shade-600 bg-shade-800 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                                        :aria-label="
                                            t('shared.table.select_row', {
                                                name: amenity.description,
                                            })
                                        "
                                    />
                                </td>
                                <ImageWithText
                                    :image="amenity.propertyLowQualityImage"
                                    :preview="amenity.propertyHighQualityImage"
                                    :text="amenity.propertyTitle"
                                />
                                <Text :text="amenity.description" />
                                <Text
                                    :text="
                                        amenity.createdAt ??
                                        t('shared.table.not_available')
                                    "
                                />
                                <Text
                                    :text="
                                        amenity.updatedAt ??
                                        t('shared.table.not_available')
                                    "
                                />
                                <Actions
                                    :show-url="
                                        AmenityController.show.url(amenity.uuid)
                                    "
                                    :edit-url="
                                        AmenityController.edit.url(amenity.uuid)
                                    "
                                    :delete-url="
                                        AmenityController.destroy.url(
                                            amenity.uuid,
                                        )
                                    "
                                    :resource="ResourceEnum.Amenity"
                                />
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <Pagination
            v-if="showPagination()"
            class="shrink-0"
            :total="amenities.total"
            :from="amenities.from"
            :to="amenities.to"
            :links="amenities.links"
            :prev-page-url="amenities.prevPageUrl"
            :next-page-url="amenities.nextPageUrl"
        />
    </div>
</template>
