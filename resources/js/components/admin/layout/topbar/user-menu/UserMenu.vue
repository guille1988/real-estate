<script setup lang="ts">
import { Menu } from '@headlessui/vue';

import UserDropdown from '@/components/admin/layout/topbar/user-menu/UserDropdown.vue';
import UserMenuButton from '@/components/admin/layout/topbar/user-menu/UserMenuButton.vue';
</script>

<template>
    <Menu as="div" class="relative">
        <UserMenuButton />
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <UserDropdown />
        </transition>
    </Menu>
</template>
