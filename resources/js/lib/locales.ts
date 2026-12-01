import { LocaleEnum } from '@/types/app/enums/LocaleEnum';
import type { TranslatableOptionInterface } from '@/types/app/interfaces/TranslatableOptionInterface';

export const locales: TranslatableOptionInterface<LocaleEnum>[] = [
    { value: LocaleEnum.English, label: 'shared.language.english' },
    { value: LocaleEnum.Spanish, label: 'shared.language.spanish' },
    { value: LocaleEnum.French, label: 'shared.language.french' },
    { value: LocaleEnum.Italian, label: 'shared.language.italian' },
];
