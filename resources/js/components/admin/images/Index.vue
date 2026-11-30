<script setup lang="ts">
import { StarIcon } from '@heroicons/vue/24/outline';
import { StarIcon as StarIconSolid } from '@heroicons/vue/24/solid';
import { Link, router } from '@inertiajs/vue3';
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

const isDefault: OptionInterface<number | string>[] = [
    { label: 'Yes', value: '1' },
    { label: 'No', value: '0' },
];

const filters: Record<string, OptionInterface<number | string>[]> = {
    isDefault: isDefault,
};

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
        confirmation:
            'Are you sure you want to delete the selected images?. This action cannot be undone.',
        success: 'Images has been deleted successfully',
    },
);

const markAsDefault = (uuid: string): void => {
    router.patch(
        ImageMarkAsDefaultController.url(uuid),
        {},
        {
            preserveScroll: true,
            onSuccess: (): void => {
                toast.success('Image has been marked as default successfully');
            },
        },
    );
};
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-white">Images</h1>
                <p class="mt-2 text-sm text-gray-300">
                    A list of all the images of a property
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
                        :href="ImageController.create.url()"
                        class="block rounded-md bg-purple-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-purple-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-purple-500"
                    >
                        Add Images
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
                                <TableHeader
                                    label="Created At"
                                    column="createdAt"
                                />
                                <TableHeader
                                    label="Updated At"
                                    column="updatedAt"
                                />
                                <TableHeader
                                    label="Actions"
                                    column="actions"
                                    :sort="false"
                                />
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-white/10 bg-gray-900">
                            <tr v-for="image in images.data" :key="image.uuid">
                                <td class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :value="image.uuid"
                                        :checked="isSelected(image.uuid)"
                                        @change="toggleSelection(image.uuid)"
                                        class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-purple-500 focus:ring-purple-500"
                                        :aria-label="`Select ${image.property}`"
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
                                            class="inline-flex items-center rounded-md bg-red-900/30 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-red-400 uppercase ring-1 ring-red-500/50 ring-inset"
                                        >
                                            Default
                                        </span>
                                    </template>
                                </ImageWithText>
                                <Text :text="image.createdAt ?? 'N/A'" />
                                <Text :text="image.updatedAt ?? 'N/A'" />
                                <Actions
                                    :delete-url="
                                        ImageController.destroy.url(image.uuid)
                                    "
                                    resource="image"
                                >
                                    <span
                                        v-if="image.isDefault"
                                        title="Default Image"
                                        class="text-yellow-400"
                                    >
                                        <StarIconSolid
                                            class="size-6"
                                            aria-hidden="true"
                                        />
                                    </span>
                                    <button
                                        v-else
                                        type="button"
                                        title="Mark Image As Default"
                                        class="text-purple-400 hover:text-yellow-300"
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
