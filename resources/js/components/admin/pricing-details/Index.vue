<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

import PricingDetailBulkDestroyController from '@/actions/App/Http/Controllers/Admin/PricingDetailBulkDestroyController';
import PricingDetailController from '@/actions/App/Http/Controllers/Admin/PricingDetailController';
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
import type { PricingDetailCategoryEnum } from '@/types/admin/enums/PricingDetailCategoryEnum';
import { PricingDetailCategoryColors } from '@/types/admin/enums/PricingDetailCategoryEnum';
import type { IndexPricingDetailInterface } from '@/types/admin/interfaces/IndexPricingDetailInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    pricingDetails,
    categories,
}: {
    pricingDetails: PaginatedInterface<IndexPricingDetailInterface>;
    categories: OptionInterface<PricingDetailCategoryEnum>[];
} = defineProps<{
    pricingDetails: PaginatedInterface<IndexPricingDetailInterface>;
    categories: OptionInterface<PricingDetailCategoryEnum>[];
}>();

const filters: Record<string, OptionInterface<number | string>[]> = {
    category: categories,
};

const showPagination = (): boolean => pricingDetails.lastPage > 1;

const {
    selected,
    isSelected,
    toggleSelection,
    allOnPageSelected,
    toggleSelectAll,
    bulkDelete,
}: TableSelectionInterface = useTableSelection(
    (): { uuid: string }[] => pricingDetails.data,
    {
        bulkDestroyUrl: PricingDetailBulkDestroyController.url(),
        confirmation:
            'Are you sure you want to delete the selected pricing details?. This action cannot be undone.',
        success: 'Pricing Details has been deleted successfully',
    },
);
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-white">
                    Pricing Details
                </h1>
                <p class="mt-2 text-sm text-gray-300">
                    A list of all pricing details for properties.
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
                        :title="`Delete Selected (${selected.size})`"
                    >
                        Delete Selected ({{ selected.size }})
                    </button>

                    <Link
                        prefetch
                        :href="PricingDetailController.create.url()"
                        class="block rounded-md bg-purple-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-purple-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
                    >
                        Add Pricing Details
                    </Link>
                </div>
            </div>
        </div>
        <div class="mt-8 flex min-h-0 flex-1 flex-col">
            <div class="min-h-0 flex-1 overflow-auto">
                <div class="inline-block min-w-full py-2 align-middle">
                    <table
                        class="relative min-w-full table-fixed divide-y divide-white/15"
                    >
                        <thead>
                            <tr>
                                <th scope="col" class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :checked="allOnPageSelected"
                                        @change="toggleSelectAll"
                                        class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-purple-500 focus:ring-purple-500"
                                        aria-label="Select all on page"
                                    />
                                </th>
                                <TableHeader
                                    label="Property"
                                    column="property"
                                    :sort="false"
                                />
                                <TableHeader label="Name" column="name" />
                                <TableHeader label="Price" column="price" />
                                <TableHeader
                                    label="Category"
                                    column="category"
                                />
                                <TableHeader
                                    label="Actions"
                                    column="actions"
                                    :sort="false"
                                />
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-white/10 bg-gray-900">
                            <tr
                                v-for="pricingDetail in pricingDetails.data"
                                :key="pricingDetail.uuid"
                            >
                                <td class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :value="pricingDetail.uuid"
                                        :checked="
                                            isSelected(pricingDetail.uuid)
                                        "
                                        @change="
                                            toggleSelection(pricingDetail.uuid)
                                        "
                                        class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-purple-500 focus:ring-purple-500"
                                        :aria-label="`Select ${pricingDetail.name}`"
                                    />
                                </td>
                                <ImageWithText
                                    :image="
                                        pricingDetail.propertyLowQualityImage
                                    "
                                    :preview="
                                        pricingDetail.propertyHighQualityImage
                                    "
                                    :text="pricingDetail.propertyTitle"
                                />
                                <Text :text="pricingDetail.name" />
                                <Text :text="pricingDetail.price" />
                                <Badge
                                    :badge="pricingDetail.category"
                                    :mapping="PricingDetailCategoryColors"
                                />
                                <Actions
                                    :show-url="
                                        PricingDetailController.show.url(
                                            pricingDetail.uuid,
                                        )
                                    "
                                    :edit-url="
                                        PricingDetailController.edit.url(
                                            pricingDetail.uuid,
                                        )
                                    "
                                    :delete-url="
                                        PricingDetailController.destroy.url(
                                            pricingDetail.uuid,
                                        )
                                    "
                                    resource="pricingDetail"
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
            :total="pricingDetails.total"
            :from="pricingDetails.from"
            :to="pricingDetails.to"
            :links="pricingDetails.links"
            :prev-page-url="pricingDetails.prevPageUrl"
            :next-page-url="pricingDetails.nextPageUrl"
        />
    </div>
</template>
