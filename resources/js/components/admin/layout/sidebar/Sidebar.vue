<template>
    <MobileSidebar v-model:open="isOpen" :items="items" />
    <DesktopSidebar :items="items" />
</template>

<script setup lang="ts">
import {
    ChartPieIcon,
    CurrencyDollarIcon,
    EnvelopeIcon,
    GiftIcon,
    HomeIcon,
    InboxIcon,
    InboxStackIcon,
    PhotoIcon,
    UserGroupIcon,
} from '@heroicons/vue/24/outline';
import type { Page } from '@inertiajs/core';
import { usePage } from '@inertiajs/vue3';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';

import AmenityController from '@/actions/App/Http/Controllers/Admin/AmenityController';
import ContactMessageController from '@/actions/App/Http/Controllers/Admin/ContactMessageController';
import DashboardController from '@/actions/App/Http/Controllers/Admin/DashboardController';
import ImageController from '@/actions/App/Http/Controllers/Admin/ImageController';
import InquiryController from '@/actions/App/Http/Controllers/Admin/InquiryController';
import PricingDetailController from '@/actions/App/Http/Controllers/Admin/PricingDetailController';
import PropertyController from '@/actions/App/Http/Controllers/Admin/PropertyController';
import PropertyMessageController from '@/actions/App/Http/Controllers/Admin/PropertyMessageController';
import SubscriberController from '@/actions/App/Http/Controllers/Admin/SubscriberController';
import DesktopSidebar from '@/components/admin/layout/sidebar/DesktopSidebar.vue';
import MobileSidebar from '@/components/admin/layout/sidebar/MobileSidebar.vue';
import { PageEnum } from '@/types/admin/enums/PageEnum';
import type { SidebarNavigationInterface } from '@/types/admin/interfaces/SidebarNavigationInterface';
import type { PageProps } from '@/types/core';

const navigationItems: SidebarNavigationInterface[] = [
    {
        name: PageEnum.Dashboard,
        route: DashboardController.url(),
        icon: ChartPieIcon,
        current: true,
    },
    {
        name: PageEnum.Properties,
        route: PropertyController.index.url(),
        icon: HomeIcon,
        current: false,
    },
    {
        name: PageEnum.Images,
        route: ImageController.index.url(),
        icon: PhotoIcon,
        current: false,
    },
    {
        name: PageEnum.PricingDetails,
        route: PricingDetailController.index.url(),
        icon: CurrencyDollarIcon,
        current: false,
    },
    {
        name: PageEnum.Amenities,
        route: AmenityController.index.url(),
        icon: GiftIcon,
        current: false,
    },
    {
        name: PageEnum.PropertyMessages,
        route: PropertyMessageController.index.url(),
        icon: EnvelopeIcon,
        current: false,
    },
    {
        name: PageEnum.Inquiries,
        route: InquiryController.index.url(),
        icon: InboxIcon,
        current: false,
    },
    {
        name: PageEnum.ContactMessages,
        route: ContactMessageController.index.url(),
        icon: InboxStackIcon,
        current: false,
    },
    {
        name: PageEnum.Subscribers,
        route: SubscriberController.index.url(),
        icon: UserGroupIcon,
        current: false,
    },
];

const { open }: { open: boolean } = defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{ (e: 'update:open', value: boolean): void }>();

const isOpen: ComputedRef<boolean> = computed({
    get: (): boolean => open ?? false,
    set: (value: boolean): void => emit('update:open', value),
});

const items = computed<SidebarNavigationInterface[]>(
    (): SidebarNavigationInterface[] => {
        const page: Page<PageProps> = usePage();
        const currentPath: string = (page.url ?? '').split('?')[0] || '/';

        let found: boolean = false;

        const mapped = navigationItems.map(
            (item: SidebarNavigationInterface): SidebarNavigationInterface => {
                const isCurrent = item.route === currentPath;

                if (isCurrent) {
                    found = true;
                }

                return { ...item, current: isCurrent };
            },
        );

        if (!found) {
            return mapped.map(
                (
                    item: SidebarNavigationInterface,
                ): SidebarNavigationInterface => ({
                    ...item,
                    current: item.name === PageEnum.Dashboard,
                }),
            );
        }

        return mapped;
    },
);
</script>
