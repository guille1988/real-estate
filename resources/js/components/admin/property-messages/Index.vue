<script setup lang="ts">
import type { GlobalEvent } from '@inertiajs/core';
import { router } from '@inertiajs/vue3';
import { onUnmounted } from 'vue';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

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
import { budgetLabel, readLabel } from '@/lib/badgeLabels';
import { propertyTypeLabels } from '@/lib/propertyTypes';
import { t } from '@/lib/translations';
import { yesNoOptions } from '@/lib/yesNoOptions';
import { ResourceEnum } from '@/types/admin/enums/ResourceEnum';
import type { IndexPropertyMessageInterface } from '@/types/admin/interfaces/IndexPropertyMessageInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { PropertyMessageBudgetEnum } from '@/types/app/enums/PropertyMessageBudgetEnum';
import { PropertyMessageBudgetColors } from '@/types/app/enums/PropertyMessageBudgetEnum';
import type { PropertyTypeEnum } from '@/types/app/enums/PropertyTypeEnum';
import { PropertyTypeColors } from '@/types/app/enums/PropertyTypeEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    propertyMessages,
    propertyTypes,
    budgets,
}: {
    propertyMessages: PaginatedInterface<IndexPropertyMessageInterface>;
    propertyTypes: OptionInterface<PropertyTypeEnum>[];
    budgets: OptionInterface<PropertyMessageBudgetEnum>[];
} = defineProps<{
    propertyMessages: PaginatedInterface<IndexPropertyMessageInterface>;
    propertyTypes: OptionInterface<PropertyTypeEnum>[];
    budgets: OptionInterface<PropertyMessageBudgetEnum>[];
}>();

const filters: ComputedRef<Record<string, OptionInterface<number | string>[]>> =
    computed((): Record<string, OptionInterface<number | string>[]> => ({
        propertyType: propertyTypes,
        read: yesNoOptions(),
        budget: budgets,
    }));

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
        confirmation: 'admin.property_messages.index.confirm_bulk_delete',
        success: 'admin.property_messages.index.bulk_deleted',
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
                <h1 class="text-base font-semibold text-ink">
                    {{ t('admin.property_messages.index.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.property_messages.index.description') }}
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
                                    :label="t('admin.columns.first_name')"
                                    column="firstName"
                                />
                                <TableHeader
                                    :label="t('admin.columns.last_name')"
                                    column="lastName"
                                />
                                <TableHeader
                                    :label="t('admin.columns.email')"
                                    column="email"
                                />
                                <TableHeader
                                    :label="t('admin.columns.read')"
                                    column="read"
                                    :sort="false"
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
                                    :label="t('admin.columns.property_type')"
                                    column="propertyType"
                                />
                                <TableHeader
                                    :label="t('admin.columns.budget')"
                                    column="budget"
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
                                        class="h-4 w-4 rounded border-shade-600 bg-shade-800 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                                        :aria-label="
                                            t('shared.table.select_row', {
                                                name: propertyMessage.email,
                                            })
                                        "
                                    />
                                </td>
                                <Text :text="propertyMessage.firstName" />
                                <Text :text="propertyMessage.lastName" />
                                <Text :text="propertyMessage.email" />
                                <Badge
                                    :badge="
                                        getReadBadge(propertyMessage.readAt)
                                    "
                                    :label="readLabel(propertyMessage.readAt)"
                                    :mapping="badgeColorMapping"
                                />
                                <Text :text="propertyMessage.bathrooms" />
                                <Text :text="propertyMessage.bedrooms" />
                                <Badge
                                    :badge="propertyMessage.propertyType"
                                    :label="
                                        t(
                                            propertyTypeLabels[
                                                propertyMessage.propertyType
                                            ],
                                        )
                                    "
                                    :mapping="PropertyTypeColors"
                                />
                                <Badge
                                    :badge="propertyMessage.budget"
                                    :label="budgetLabel(propertyMessage.budget)"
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
                                    :resource="ResourceEnum.PropertyMessage"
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
