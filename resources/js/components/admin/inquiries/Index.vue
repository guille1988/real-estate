<script setup lang="ts">
import type { GlobalEvent } from '@inertiajs/core';
import { router } from '@inertiajs/vue3';
import { onUnmounted } from 'vue';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import InquiryBulkDestroyController from '@/actions/App/Http/Controllers/Admin/InquiryBulkDestroyController';
import InquiryController from '@/actions/App/Http/Controllers/Admin/InquiryController';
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
import { readLabel } from '@/lib/badgeLabels';
import { t } from '@/lib/translations';
import { yesNoOptions } from '@/lib/yesNoOptions';
import { ResourceEnum } from '@/types/admin/enums/ResourceEnum';
import type { IndexInquiryInterface } from '@/types/admin/interfaces/IndexInquiryInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    inquiries,
}: {
    inquiries: PaginatedInterface<IndexInquiryInterface>;
} = defineProps<{
    inquiries: PaginatedInterface<IndexInquiryInterface>;
}>();

const filters: ComputedRef<Record<string, OptionInterface<number | string>[]>> =
    computed((): Record<string, OptionInterface<number | string>[]> => ({
        read: yesNoOptions(),
    }));

const badgeColorMapping: Record<string, string> = {
    read: 'green',
    unread: 'red',
};

const getReadBadge = (read: undefined | null | string): string =>
    read === undefined || read === null ? 'unread' : 'read';

const showPagination = (): boolean => inquiries.lastPage > 1;

const {
    selected,
    isSelected,
    toggleSelection,
    allOnPageSelected,
    toggleSelectAll,
    bulkDelete,
}: TableSelectionInterface = useTableSelection(
    (): { uuid: string }[] => inquiries.data,
    {
        bulkDestroyUrl: InquiryBulkDestroyController.url(),
        confirmation: 'admin.inquiries.index.confirm_bulk_delete',
        success: 'admin.inquiries.index.bulk_deleted',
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
            router.reload({ only: ['inquiries'] });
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
                    {{ t('admin.inquiries.index.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.inquiries.index.description') }}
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
                                    :label="t('admin.columns.property')"
                                    column="property"
                                    :sort="false"
                                />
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
                                    :label="t('admin.columns.phone')"
                                    column="phone"
                                    :sort="false"
                                />
                                <TableHeader
                                    :label="t('admin.columns.read')"
                                    column="read"
                                    :sort="false"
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
                                v-for="inquiry in inquiries.data"
                                :key="inquiry.uuid"
                            >
                                <td class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :value="inquiry.uuid"
                                        :checked="isSelected(inquiry.uuid)"
                                        @change="toggleSelection(inquiry.uuid)"
                                        class="h-4 w-4 rounded border-shade-600 bg-shade-800 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                                        :aria-label="
                                            t('shared.table.select_row', {
                                                name: inquiry.email,
                                            })
                                        "
                                    />
                                </td>
                                <ImageWithText
                                    :image="inquiry.propertyLowQualityImage"
                                    :preview="inquiry.propertyHighQualityImage"
                                    :text="inquiry.propertyTitle"
                                />
                                <Text :text="inquiry.firstName" />
                                <Text :text="inquiry.lastName" />
                                <Text :text="inquiry.email" />
                                <Text :text="inquiry.phone" />
                                <Badge
                                    :badge="getReadBadge(inquiry.readAt)"
                                    :label="readLabel(inquiry.readAt)"
                                    :mapping="badgeColorMapping"
                                />
                                <Actions
                                    :show-url="
                                        InquiryController.show.url(inquiry.uuid)
                                    "
                                    :delete-url="
                                        InquiryController.destroy.url(
                                            inquiry.uuid,
                                        )
                                    "
                                    :resource="ResourceEnum.Inquiry"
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
            :total="inquiries.total"
            :from="inquiries.from"
            :to="inquiries.to"
            :links="inquiries.links"
            :prev-page-url="inquiries.prevPageUrl"
            :next-page-url="inquiries.nextPageUrl"
        />
    </div>
</template>
