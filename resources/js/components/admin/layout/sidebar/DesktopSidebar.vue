<script setup lang="ts">
import RealEstateSidebarTitle from '@/components/admin/layout/sidebar/RealEstateSidebarTitle.vue';
import SidebarNav from '@/components/admin/layout/sidebar/SidebarNav.vue';
import type { SidebarNavigationInterface } from '@/types/admin/interfaces/SidebarNavigationInterface';

defineProps<{
    items: SidebarNavigationInterface[];
}>();
</script>

<template>
    <div
        class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col"
    >
        <div
            class="relative flex grow flex-col gap-y-5 overflow-y-auto bg-canvas px-6 pb-4 after:pointer-events-none after:absolute after:inset-y-0 after:right-0 after:w-px after:bg-ink/10 dark:bg-[#0a0a0a]"
        >
            <RealEstateSidebarTitle />
            <SidebarNav :items="items" />
        </div>
    </div>
</template>
