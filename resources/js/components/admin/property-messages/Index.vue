<script setup lang="ts">
import type { GlobalEvent } from '@inertiajs/core';
import { router } from '@inertiajs/vue3';
import { onUnmounted } from 'vue';

import PropertyMessageBulkDestroyController from '@/actions/App/Http/Controllers/Admin/PropertyMessageBulkDestroyController';
import PropertyMessageController from '@/actions/App/Http/Controllers/Admin/PropertyMessageController';
import Actions from '@/components/shared/tables/fields/Actions.vue';
import Badge from '@/components/shared/tables/fields/Badge.vue';
import Text from '@/components/shared/tables/fields/Text.vue';
import FilterHandler from '@/components/shared/tables/filter-handler/FilterHandler.vue';
import Pagination from '@/components/shared/tables/Pagination.vue';
import ResetFilters from '@/components/shared/tables/ResetFilters.vue';
import SearchBar from '@/components/shared/tables/SearchBar.vue';
import TableHeader from '@/components/shared/tables/TableHeader.vue';
import { useTableSelection } from '@/composables/useTableSelection';
import type { IndexPropertyMessageInterface } from '@/types/admin/interfaces/IndexPropertyMessageInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import {
    PropertyMessageBudgetColors,
    PropertyMessageBudgetLabels,
} from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import { PropertyTypeColors } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    propertyMessages,
    propertyTypes,
    budget,
}: {
    propertyMessages: PaginatedInterface<IndexPropertyMessageInterface>;
    propertyTypes: OptionInterface<PropertyTypeEnum>[];
    budget: OptionInterface<PropertyMessageBudgetEnum>[];
} = defineProps<{
    propertyMessages: PaginatedInterface<IndexPropertyMessageInterface>;
    propertyTypes: OptionInterface<PropertyTypeEnum>[];
    budget: OptionInterface<PropertyMessageBudgetEnum>[];
}>();

const read: OptionInterface<number | string>[] = [
    { label: 'Yes', value: '1' },
    { label: 'No', value: '0' },
];

const filters: Record<string, OptionInterface<number | string>[]> = {
    propertyType: propertyTypes,
    read: read,
    budget: budget,
};

const badgeColorMapping: Record<string, string> = {
    read: 'green',
    unread: 'red',
};

const getReadBadge = (read: undefined | null | string): string =>
    read === undefined || read === null ? 'unread' : 'read';

const showPagination = (): boolean => propertyMessages.lastPage > 1;

const {
    selected,
    isSelected,
    toggleSelection,
    allOnPageSelected,
    toggleSelectAll,
    bulkDelete,
}: TableSelectionInterface = useTableSelection(
    (): { uuid: string }[] => propertyMessages.data,
    {
        bulkDestroyUrl: PropertyMessageBulkDestroyController.url(),
        confirmation:
            'Are you sure you want to delete the selected property messages?. This action cannot be undone.',
        success: 'Property Messages has been deleted successfully',
    },
);

/*
 * The back button of the browser restores the list as it was kept in its
 * history, so a message opened in between still shows as unread there.
 */
const stopListening = router.on(
    'navigate',
    (event: GlobalEvent<'navigate'>): void => {
        if (event.detail.type === 'history') {
            router.reload({ only: ['propertyMessages'] });
        }
    },
);

onUnmounted(stopListening);
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold text-white">
                    Property Messages
                </h1>
                <p class="mt-2 text-sm text-gray-300">
                    A list of all property messages.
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
                                    label="First Name"
                                    column="firstName"
                                />
                                <TableHeader
                                    label="Last Name"
                                    column="lastName"
                                />
                                <TableHeader label="E-mail" column="email" />
                                <TableHeader
                                    label="Read"
                                    column="read"
                                    :sort="false"
                                />
                                <TableHeader
                                    label="Bathrooms"
                                    column="bathrooms"
                                />
                                <TableHeader
                                    label="Bedrooms"
                                    column="bedrooms"
                                />
                                <TableHeader
                                    label="Property Type"
                                    column="propertyType"
                                />
                                <TableHeader label="Budget" column="budget" />
                                <TableHeader
                                    label="Actions"
                                    column="actions"
                                    :sort="false"
                                />
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-white/10 bg-gray-900">
                            <tr
                                v-for="propertyMessage in propertyMessages.data"
                                :key="propertyMessage.uuid"
                            >
                                <td class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :value="propertyMessage.uuid"
                                        :checked="
                                            isSelected(propertyMessage.uuid)
                                        "
                                        @change="
                                            toggleSelection(
                                                propertyMessage.uuid,
                                            )
                                        "
                                        class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-purple-500 focus:ring-purple-500"
                                        :aria-label="`Select ${propertyMessage.email}`"
                                    />
                                </td>
                                <Text :text="propertyMessage.firstName" />
                                <Text :text="propertyMessage.lastName" />
                                <Text :text="propertyMessage.email" />
                                <Badge
                                    :badge="
                                        getReadBadge(propertyMessage.readAt)
                                    "
                                    :mapping="badgeColorMapping"
                                />
                                <Text :text="propertyMessage.bathrooms" />
                                <Text :text="propertyMessage.bedrooms" />
                                <Badge
                                    :badge="propertyMessage.propertyType"
                                    :mapping="PropertyTypeColors"
                                />
                                <Badge
                                    :badge="propertyMessage.budget"
                                    :label="
                                        PropertyMessageBudgetLabels[
                                            propertyMessage.budget
                                        ]
                                    "
                                    :mapping="PropertyMessageBudgetColors"
                                />
                                <Actions
                                    :show-url="
                                        PropertyMessageController.show.url(
                                            propertyMessage.uuid,
                                        )
                                    "
                                    :delete-url="
                                        PropertyMessageController.destroy.url(
                                            propertyMessage.uuid,
                                        )
                                    "
                                    resource="propertyMessage"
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
            :total="propertyMessages.total"
            :from="propertyMessages.from"
            :to="propertyMessages.to"
            :links="propertyMessages.links"
            :prev-page-url="propertyMessages.prevPageUrl"
            :next-page-url="propertyMessages.nextPageUrl"
        />
    </div>
</template>
