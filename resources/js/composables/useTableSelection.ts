import { router } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { computed, ref } from 'vue';
import { toast } from 'vue3-toastify';

import { t } from '@/lib/translations';
import type { TableSelectionInterface } from '@/types/admin/interfaces/TableSelectionInterface';
import type { TableSelectionOptionsInterface } from '@/types/admin/interfaces/TableSelectionOptionsInterface';

/*
 * The rows a table of the panel has marked, and the deletion of all of them
 * at once. The rows are read through a function so the selection follows the
 * page the table is showing.
 */
export function useTableSelection(
    rows: () => { uuid: string }[],
    options: TableSelectionOptionsInterface,
): TableSelectionInterface {
    const selected: Ref<Set<string>> = ref<Set<string>>(new Set());

    const isSelected = (uuid: string): boolean => selected.value.has(uuid);

    const toggleSelection = (uuid: string): void => {
        if (selected.value.has(uuid)) {
            selected.value.delete(uuid);
        } else {
            selected.value.add(uuid);
        }

        selected.value = new Set(selected.value);
    };

    const allOnPageSelected = computed<boolean>((): boolean => {
        const current: { uuid: string }[] = rows() ?? [];

        if (current.length === 0) {
            return false;
        }

        return current.every((row: { uuid: string }): boolean =>
            selected.value.has(row.uuid),
        );
    });

    const toggleSelectAll = (): void => {
        const uuids: string[] = rows().map(
            (row: { uuid: string }): string => row.uuid,
        );

        if (uuids.every((uuid: string): boolean => selected.value.has(uuid))) {
            uuids.forEach((uuid: string): boolean =>
                selected.value.delete(uuid),
            );
        } else {
            uuids.forEach((uuid: string): Set<string> =>
                selected.value.add(uuid),
            );
        }

        selected.value = new Set(selected.value);
    };

    const bulkDelete = (): void => {
        if (selected.value.size === 0) {
            return;
        }

        if (!confirm(t(options.confirmation))) {
            return;
        }

        router.post(
            options.bulkDestroyUrl,
            { uuids: Array.from(selected.value) },
            {
                onSuccess: (): void => {
                    selected.value.clear();
                    selected.value = new Set();

                    toast.success(t(options.success));
                },
            },
        );
    };

    return {
        selected,
        isSelected,
        toggleSelection,
        allOnPageSelected,
        toggleSelectAll,
        bulkDelete,
    };
}
