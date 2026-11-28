import type { ComputedRef, Ref } from 'vue';

export interface TableSelectionInterface {
    selected: Ref<Set<string>>;
    isSelected: (uuid: string) => boolean;
    toggleSelection: (uuid: string) => void;
    allOnPageSelected: ComputedRef<boolean>;
    toggleSelectAll: () => void;
    bulkDelete: () => void;
}
