import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { ComputedRef } from 'vue';

import type { LocaleEnum } from '@/types/app/enums/LocaleEnum';
import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';
import type { TranslationsType } from '@/types/app/types/TranslationsType';

/*
 * Each language is a file of its own, which a page downloads only when it shows that
 * language: the visitor gets one language, not the four. `loadTranslations()` loads it
 * before the page is shown (see the resolver of app.ts), so `t()` always finds it.
 */
const loaders: Record<string, () => Promise<TranslationsType>> =
    import.meta.glob<TranslationsType>('../lang/*.json', {
        import: 'default',
    });

const dictionaries: Partial<Record<LocaleEnum, TranslationsType>> = {};

export async function loadTranslations(language: LocaleEnum): Promise<void> {
    const loader: (() => Promise<TranslationsType>) | undefined =
        loaders[`../lang/${language}.json`];

    if (loader === undefined) {
        throw new Error(`There are no translations for [${language}].`);
    }

    dictionaries[language] ??= await loader();
}

const page = usePage();

/*
 * The language comes from the page the backend sent, never from the browser:
 * the first render happens on the server, where there is no document, and it
 * must already be in the right language.
 */
export const locale: ComputedRef<LocaleEnum> = computed(
    (): LocaleEnum => page.props.locale,
);

const isDictionary = (node: unknown): node is Record<string, unknown> =>
    typeof node === 'object' && node !== null;

const dictionary = (): TranslationsType => {
    const loaded: TranslationsType | undefined = dictionaries[locale.value];

    if (loaded === undefined) {
        throw new Error(
            `The translations of [${locale.value}] were not loaded.`,
        );
    }

    return loaded;
};

export function t(
    key: TranslationKeyType,
    replacements: Record<string, string | number> = {},
): string {
    let node: unknown = dictionary();

    for (const segment of key.split('.')) {
        node = isDictionary(node) ? node[segment] : undefined;
    }

    if (typeof node !== 'string') {
        return key;
    }

    // Each placeholder is read whole, so :to never eats the start of :total.
    return node.replace(
        /:([A-Za-z_]+)/g,
        (placeholder: string, name: string): string => {
            const value: string | number | undefined = replacements[name];

            return value === undefined ? placeholder : String(value);
        },
    );
}

// A whole group of lang/, for the content the site shows as a list: the offices, the team, the FAQ.
export function content<Group extends keyof TranslationsType>(
    group: Group,
): TranslationsType[Group] {
    return dictionary()[group];
}
