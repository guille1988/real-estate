<script setup lang="ts">
import type { GlobalEvent } from '@inertiajs/core';
import { router } from '@inertiajs/vue3';
import { onUnmounted } from 'vue';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import ContactMessageBulkDestroyController from '@/actions/App/Http/Controllers/Admin/ContactMessageBulkDestroyController';
import ContactMessageController from '@/actions/App/Http/Controllers/Admin/ContactMessageController';
import Actions from '@/components/shared/tables/fields/Actions.vue';
import Badge from '@/components/shared/tables/fields/Badge.vue';
import Text from '@/components/shared/tables/fields/Text.vue';
import FilterHandler from '@/components/shared/tables/filter-handler/FilterHandler.vue';
import Pagination from '@/components/shared/tables/Pagination.vue';
import ResetFilters from '@/components/shared/tables/ResetFilters.vue';
import SearchBar from '@/components/shared/tables/SearchBar.vue';
import TableHeader from '@/components/shared/tables/TableHeader.vue';
import { useTableSelection } from '@/composables/useTableSelection';
import { inquiryTypeLabels, readLabel, sourceLabels } from '@/lib/badgeLabels';
import { t } from '@/lib/translations';
import { yesNoOptions } from '@/lib/yesNoOptions';
import { ResourceEnum } from '@/types/admin/enums/ResourceEnum';
import type { IndexContactMessageInterface } from '@/types/admin/interfaces/IndexContactMessageInterface';
import type { PaginatedInterface } from '@/types/admin/interfaces/PaginatedInterface';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { ContactMessageInquiryTypeEnum } from '@/types/app/enums/ContactMessageInquiryTypeEnum';
import { ContactMessageInquiryTypeColors } from '@/types/app/enums/ContactMessageInquiryTypeEnum';
import type { ContactMessageSourceEnum } from '@/types/app/enums/ContactMessageSourceEnum';
import { ContactMessageSourceColors } from '@/types/app/enums/ContactMessageSourceEnum';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

const {
    contactMessages,
    inquiryTypes,
    sources,
}: {
    contactMessages: PaginatedInterface<IndexContactMessageInterface>;
    inquiryTypes: OptionInterface<ContactMessageInquiryTypeEnum>[];
    sources: OptionInterface<ContactMessageSourceEnum>[];
} = defineProps<{
    contactMessages: PaginatedInterface<IndexContactMessageInterface>;
    inquiryTypes: OptionInterface<ContactMessageInquiryTypeEnum>[];
    sources: OptionInterface<ContactMessageSourceEnum>[];
}>();

const filters: ComputedRef<Record<string, OptionInterface<number | string>[]>> =
    computed((): Record<string, OptionInterface<number | string>[]> => ({
        read: yesNoOptions(),
        inquiryType: inquiryTypes,
        source: sources,
    }));

const badgeColorMapping: Record<string, string> = {
    read: 'green',
    unread: 'red',
};

const getReadBadge = (read: undefined | null | string): string =>
    read === undefined || read === null ? 'unread' : 'read';

const showPagination = (): boolean => contactMessages.lastPage > 1;

const {
    selected,
    isSelected,
    toggleSelection,
    allOnPageSelected,
    toggleSelectAll,
    bulkDelete,
}: TableSelectionInterface = useTableSelection(
    (): { uuid: string }[] => contactMessages.data,
    {
        bulkDestroyUrl: ContactMessageBulkDestroyController.url(),
        confirmation: 'admin.contact_messages.index.confirm_bulk_delete',
        success: 'admin.contact_messages.index.bulk_deleted',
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
            router.reload({ only: ['contactMessages'] });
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
                    {{ t('admin.contact_messages.index.title') }}
                </h1>
                <p class="mt-2 text-sm text-shade-300">
                    {{ t('admin.contact_messages.index.description') }}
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
                                    :label="t('admin.columns.inquiry_type')"
                                    column="inquiryType"
                                />
                                <TableHeader
                                    :label="t('admin.columns.source')"
                                    column="source"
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
                                v-for="contactMessage in contactMessages.data"
                                :key="contactMessage.uuid"
                            >
                                <td class="relative w-10 px-4">
                                    <input
                                        type="checkbox"
                                        :value="contactMessage.uuid"
                                        :checked="
                                            isSelected(contactMessage.uuid)
                                        "
                                        @change="
                                            toggleSelection(contactMessage.uuid)
                                        "
                                        class="h-4 w-4 rounded border-shade-600 bg-shade-800 text-purple-600 focus:ring-purple-500 dark:text-purple-500"
                                        :aria-label="
                                            t('shared.table.select_row', {
                                                name: contactMessage.email,
                                            })
                                        "
                                    />
                                </td>
                                <Text :text="contactMessage.firstName" />
                                <Text :text="contactMessage.lastName" />
                                <Text :text="contactMessage.email" />
                                <Text :text="contactMessage.phone" />
                                <Badge
                                    :badge="getReadBadge(contactMessage.readAt)"
                                    :label="readLabel(contactMessage.readAt)"
                                    :mapping="badgeColorMapping"
                                />
                                <Badge
                                    :badge="contactMessage.inquiryType"
                                    :label="
                                        t(
                                            inquiryTypeLabels[
                                                contactMessage.inquiryType
                                            ],
                                        )
                                    "
                                    :mapping="ContactMessageInquiryTypeColors"
                                />
                                <Badge
                                    :badge="contactMessage.source"
                                    :label="
                                        t(sourceLabels[contactMessage.source])
                                    "
                                    :mapping="ContactMessageSourceColors"
                                />
                                <Actions
                                    :show-url="
                                        ContactMessageController.show.url(
                                            contactMessage.uuid,
                                        )
                                    "
                                    :delete-url="
                                        ContactMessageController.destroy.url(
                                            contactMessage.uuid,
                                        )
                                    "
                                    :resource="ResourceEnum.ContactMessage"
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
            :total="contactMessages.total"
            :from="contactMessages.from"
            :to="contactMessages.to"
            :links="contactMessages.links"
            :prev-page-url="contactMessages.prevPageUrl"
            :next-page-url="contactMessages.nextPageUrl"
        />
    </div>
</template>
