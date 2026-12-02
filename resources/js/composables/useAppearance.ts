import { usePage } from '@inertiajs/vue3';
import type { ComputedRef, Ref } from 'vue';
import { computed, ref } from 'vue';

import { AppearanceEnum } from '@/types/app/enums/AppearanceEnum';

interface UseAppearanceReturn {
    appearance: ComputedRef<AppearanceEnum>;
    isDark: Readonly<Ref<boolean>>;
    updateAppearance: (value: AppearanceEnum) => void;
}

// Whether the page is painted dark now, for what is not drawn with CSS, like the charts.
const isDark: Ref<boolean> = ref(false);

const prefersDark = (): boolean =>
    window.matchMedia('(prefers-color-scheme: dark)').matches;

const paint = (value: AppearanceEnum): void => {
    const dark: boolean =
        value === AppearanceEnum.System
            ? prefersDark()
            : value === AppearanceEnum.Dark;

    document.documentElement.classList.toggle(AppearanceEnum.Dark, dark);
    isDark.value = dark;
};

/*
 * What the person just picked, shown at once. Until the backend answers with the same
 * value, a page asked for before the change must not paint the old one back. It is only
 * set in the browser, so the server never shares it between requests.
 */
const chosenAppearance: Ref<AppearanceEnum | null> = ref(null);

// The appearance last painted, so a change of the system's theme repaints it.
let paintedAppearance: AppearanceEnum = AppearanceEnum.System;

/*
 * Starts from the appearance of the first page, which the server painted, so a change of the
 * system's theme while it is open repaints only a page that follows the system.
 */
export function followSystemAppearance(initial: AppearanceEnum): void {
    paintedAppearance = initial;

    isDark.value = document.documentElement.classList.contains(
        AppearanceEnum.Dark,
    );

    window
        .matchMedia('(prefers-color-scheme: dark)')
        .addEventListener('change', (): void => paint(paintedAppearance));
}

// The public site and the panel keep an appearance each, so every page paints the one it brings.
export function syncAppearance(value: AppearanceEnum): void {
    if (chosenAppearance.value !== null && value !== chosenAppearance.value) {
        return;
    }

    chosenAppearance.value = null;
    paintedAppearance = value;

    paint(value);
}

export function useAppearance(): UseAppearanceReturn {
    const page = usePage();

    const appearance: ComputedRef<AppearanceEnum> = computed(
        (): AppearanceEnum => chosenAppearance.value ?? page.props.appearance,
    );

    const updateAppearance = (value: AppearanceEnum): void => {
        chosenAppearance.value = value;
        paintedAppearance = value;

        paint(value);
    };

    return { appearance, isDark, updateAppearance };
}
