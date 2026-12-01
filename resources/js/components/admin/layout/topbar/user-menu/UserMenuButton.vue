<script setup lang="ts">
import { MenuButton } from '@headlessui/vue';
import { ChevronDownIcon } from '@heroicons/vue/20/solid';
import type { ComputedRef } from 'vue';

import { useAuthUser } from '@/composables/useAuthUser';
import { t } from '@/lib/translations';
import type { UserInterface } from '@/types/app/interfaces/UserInterface';

const user: ComputedRef<UserInterface> = useAuthUser();
</script>

<template>
    <MenuButton class="relative flex items-center">
        <span class="absolute -inset-1.5" />
        <span class="sr-only">{{ t('admin.user_menu.open') }}</span>
        <img
            class="size-8 rounded-full bg-shade-800 outline -outline-offset-1 outline-ink/10"
            :src="user.thumbnail ?? ''"
            alt=""
        />
        <span class="hidden lg:flex lg:items-center">
            <span
                class="ml-4 text-sm/6 font-semibold text-ink"
                aria-hidden="true"
                >{{ user.name }}</span
            >
            <ChevronDownIcon
                class="ml-2 size-5 text-shade-500"
                aria-hidden="true"
            />
        </span>
    </MenuButton>
</template>
