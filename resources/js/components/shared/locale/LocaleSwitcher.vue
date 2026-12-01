<script setup lang="ts">
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import { CheckIcon, ChevronDownIcon } from '@heroicons/vue/20/solid';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import LocaleFlag from '@/components/shared/locale/LocaleFlag.vue';
import { locales } from '@/lib/locales';
import { savePreference } from '@/lib/preferences';
import { locale, t } from '@/lib/translations';
import type { LocaleEnum } from '@/types/app/enums/LocaleEnum';
import type { TranslatableOptionInterface } from '@/types/app/interfaces/TranslatableOptionInterface';

// The public site and the panel keep a language each, so each one says where its choice is saved.
const { url }: { url: string } = defineProps<{
    url: string;
}>();

const currentLanguage: ComputedRef<
    TranslatableOptionInterface<LocaleEnum> | undefined
> = computed((): TranslatableOptionInterface<LocaleEnum> | undefined =>
    locales.find(
        (option: TranslatableOptionInterface<LocaleEnum>): boolean =>
            option.value === locale.value,
    ),
);
</script>

<template>
    <Menu as="div" class="relative" data-test="locale-switcher">
        <MenuButton
            class="flex items-center gap-x-2 rounded-md px-2 py-1.5 text-sm text-ink transition-colors hover:bg-ink/5"
            :aria-label="t('shared.language.title')"
        >
            <LocaleFlag :locale="locale" />
            <!-- A phone has room for the flag only; the menu names every language. -->
            <span class="hidden sm:inline">{{
                t(currentLanguage?.label ?? 'shared.language.english')
            }}</span>
            <ChevronDownIcon class="size-4 text-shade-500" aria-hidden="true" />
        </MenuButton>

        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <MenuItems
                class="absolute right-0 z-50 mt-2 w-40 origin-top-right rounded-md bg-canvas py-2 shadow-lg outline -outline-offset-1 outline-ink/10 dark:bg-shade-800 dark:shadow-none"
            >
                <MenuItem
                    v-for="{ value, label } in locales"
                    :key="value"
                    v-slot="{ active }"
                >
                    <button
                        type="button"
                        class="flex w-full items-center gap-x-2 px-3 py-1 text-left text-sm/6 text-ink"
                        :class="{ 'bg-ink/5 outline-hidden': active }"
                        :data-test="`locale-${value}`"
                        @click="savePreference(url, { locale: value })"
                    >
                        <LocaleFlag :locale="value" />
                        {{ t(label) }}
                        <CheckIcon
                            class="ml-auto size-4"
                            :class="
                                locale === value
                                    ? 'text-purple-600 dark:text-purple-400'
                                    : 'invisible'
                            "
                            aria-hidden="true"
                        />
                    </button>
                </MenuItem>
            </MenuItems>
        </transition>
    </Menu>
</template>
