import {
    ComputerDesktopIcon,
    MoonIcon,
    SunIcon,
} from '@heroicons/vue/20/solid';

import { AppearanceEnum } from '@/types/app/enums/AppearanceEnum';
import type { AppearanceOptionInterface } from '@/types/app/interfaces/AppearanceOptionInterface';

export const appearances: AppearanceOptionInterface[] = [
    {
        value: AppearanceEnum.Light,
        label: 'shared.appearance.light',
        icon: SunIcon,
    },
    {
        value: AppearanceEnum.Dark,
        label: 'shared.appearance.dark',
        icon: MoonIcon,
    },
    {
        value: AppearanceEnum.System,
        label: 'shared.appearance.system',
        icon: ComputerDesktopIcon,
    },
];
