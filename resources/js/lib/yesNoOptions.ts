import { t } from '@/lib/translations';
import type { OptionInterface } from '@/types/app/interfaces/OptionInterface';

// The options of a filter that is only yes or no, in the language of the page.
export const yesNoOptions = (): OptionInterface<number | string>[] => [
    { label: t('shared.filters.yes'), value: '1' },
    { label: t('shared.filters.no'), value: '0' },
];
