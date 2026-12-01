<script setup lang="ts">
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import { CheckIcon } from '@heroicons/vue/20/solid';
import type { Component, ComputedRef } from 'vue';
import { computed } from 'vue';

import { useAppearance } from '@/composables/useAppearance';
import { appearances } from '@/lib/appearances';
import { savePreference } from '@/lib/preferences';
import { t } from '@/lib/translations';
import type { AppearanceEnum } from '@/types/app/enums/AppearanceEnum';
import type { AppearanceOptionInterface } from '@/types/app/interfaces/AppearanceOptionInterface';

// The public site and the panel keep an appearance each, so each one says where its choice is saved.
const { url }: { url: string } = defineProps<{
    url: string;
}>();

const { appearance, updateAppearance } = useAppearance();

const currentIcon: ComputedRef<Component | undefined> = computed(
    (): Component | undefined =>
        appearances.find(
            (option: AppearanceOptionInterface): boolean =>
                option.value === appearance.value,
        )?.icon,
);

const choose = (value: AppearanceEnum): void => {
    updateAppearance(value);
    savePreference(url, { appearance: value });
};
</script>

<template>
    <Menu as="div" class="relative" data-test="appearance-switcher">
        <MenuButton
            class="flex items-center rounded-md p-1.5 text-ink transition-colors hover:bg-ink/5"
            :aria-label="t('shared.appearance.title')"
        >
            <component :is="currentIcon" class="size-5" aria-hidden="true" />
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
                    v-for="option in appearances"
                    :key="option.value"
                    v-slot="{ active }"
                >
                    <button
                        type="button"
                        class="flex w-full items-center gap-x-2 px-3 py-1 text-left text-sm/6 text-ink"
                        :class="{ 'bg-ink/5 outline-hidden': active }"
                        :data-test="`appearance-${option.value}`"
                        @click="choose(option.value)"
                    >
                        <component
                            :is="option.icon"
                            class="size-4 text-shade-400"
                            aria-hidden="true"
                        />
                        {{ t(option.label) }}
                        <CheckIcon
                            class="ml-auto size-4"
                            :class="
                                appearance === option.value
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
