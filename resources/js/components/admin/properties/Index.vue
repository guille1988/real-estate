<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import PropertyBulkDestroyController from '@/actions/App/Http/Controllers/Admin/PropertyBulkDestroyController';
import PropertyController from '@/actions/App/Http/Controllers/Admin/PropertyController';
import Actions from '@/components/shared/tables/fields/Actions.vue';
import Badge from '@/components/shared/tables/fields/Badge.vue';
import ImageWithText from '@/components/shared/tables/fields/ImageWithText.vue';
import Text from '@/components/shared/tables/fields/Text.vue';
import FilterHandler from '@/components/shared/tables/filter-handler/FilterHandler.vue';
import Pagination from '@/components/shared/tables/Pagination.vue';
import ResetFilters from '@/components/shared/tables/ResetFilters.vue';
import SearchBar from '@/components/shared/tables/SearchBar.vue';
import TableHeader from '@/components/shared/tables/TableHeader.vue';
import { useTableSelection } from '@/composables/useTableSelection';
import { propertyTypeLabels } from '@/lib/propertyTypes';
import { t } from '@/lib/translations';
import { yesNoOptions } from '@/lib/yesNoOptions';
import { ResourceEnum } from '@/types/admin/enums/ResourceEnum';
import type { IndexPropertyInterface } from '@/types/admin/interfaces/IndexPropertyInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { PropertyLocationEnum } from '@/types/app/enums/PropertyLocationEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import { PropertyTypeColors } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    properties,
    types,
    bathrooms,
    bedrooms,
    locations,
}: {
    properties: PaginatedInterface<IndexPropertyInterface>;
    bathrooms: OptionInterface<number>[];
    bedrooms: OptionInterface<number>[];
    types: OptionInterface<PropertyTypeEnum>[];
    locations: OptionInterface<PropertyLocationEnum>[];
} = defineProps<{
    properties: PaginatedInterface<IndexPropertyInterface>;
    types: OptionInterface<PropertyTypeEnum>[];
    bathrooms: OptionInterface<number>[];
    bedrooms: OptionInterface<number>[];
    locations: OptionInterface<PropertyLocationEnum>[];
}>();

const filters: ComputedRef<Record<string, OptionInterface<number | string>[]>> =
    computed((): Record<string, OptionInterface<number | string>[]> => ({
        bathrooms: bathrooms,
        bedrooms: bedrooms,
        type: types,
        location: locations,
        isFeatured: yesNoOptions(),
    }));

const showPagination = (): boolean => properties.lastPage > 1;

const {
    selected,
    isSelected,
    toggleSelection,
    allOnPageSelected,
    toggleSelectAll,
    bulkDelete,
}: TableSelectionInterface = useTableSelection(
    (): { uuid: string }[] => properties.data,
    {
        bulkDestroyUrl: PropertyBulkDestroyController.url(),
        confirmation: 'admin.properties.index.confirm_bulk_delete',
        success: 'admin.properties.index.bulk_deleted',
    },
);
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.properties.index.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.properties.index.description') }}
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
                        :href="PropertyController.create.url()"
                        class="block rounded-md bg-purple-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-purple-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
                    >
                        {{ t('admin.properties.index.add') }}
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
                                    :label="t('admin.columns.title')"
                                    column="title"
                                />
                                <TableHeader
                                    :label="t('admin.columns.bathrooms')"
                                    column="bathrooms"
                                />
                                <TableHeader
                                    :label="t('admin.columns.bedrooms')"
                                    column="bedrooms"
                                />
                                <TableHeader
                                    :label="t('admin.columns.type')"
                                    column="type"
                                />
                                <TableHeader
                                    :label="t('admin.columns.price')"
                                    column="price"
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
                                v-for="property in properties.data"
                                :key="property.uuid"
                            >
                                <td class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :value="property.uuid"
                                        :checked="isSelected(property.uuid)"
                                        @change="toggleSelection(property.uuid)"
                                        class="h-4 w-4 rounded border-shade-600 bg-shade-800 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                                        :aria-label="
                                            t('shared.table.select_row', {
                                                name: property.title,
                                            })
                                        "
                                    />
                                </td>
                                <ImageWithText
                                    :image="property.lowQualityImage"
                                    :preview="property.highQualityImage"
                                    :text="property.title"
                                >
                                    <template #badge>
                                        <span
                                            v-if="property.isFeatured"
                                            class="inline-flex items-center rounded-md bg-red-100 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-red-700 uppercase ring-1 ring-red-500/50 ring-inset dark:bg-red-900/30 dark:text-red-400"
                                        >
                                            {{
                                                t(
                                                    'admin.properties.index.featured',
                                                )
                                            }}
                                        </span>
                                    </template>
                                </ImageWithText>
                                <Text :text="property.bathrooms" />
                                <Text :text="property.bedrooms" />
                                <Badge
                                    :badge="property.type"
                                    :label="
                                        t(propertyTypeLabels[property.type])
                                    "
                                    :mapping="PropertyTypeColors"
                                />
                                <Text :text="property.price" />
                                <Actions
                                    :show-url="
                                        PropertyController.show.url(
                                            property.uuid,
                                        )
                                    "
                                    :edit-url="
                                        PropertyController.edit.url(
                                            property.uuid,
                                        )
                                    "
                                    :delete-url="
                                        PropertyController.destroy.url(
                                            property.uuid,
                                        )
                                    "
                                    :resource="ResourceEnum.Property"
                                    :delete-confirmation-message="
                                        t(
                                            'admin.properties.index.confirm_delete',
                                        )
                                    "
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
            :total="properties.total"
            :from="properties.from"
            :to="properties.to"
            :links="properties.links"
            :prev-page-url="properties.prevPageUrl"
            :next-page-url="properties.nextPageUrl"
        />
    </div>
</template>
