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
import type { SidebarNavigationInterface } from '@/types/admin/interfaces/SidebarNavigationInterface';

const navigationItems: SidebarNavigationInterface[] = [
    {
        name: 'admin.dashboard.head',
        route: DashboardController.url(),
        icon: ChartPieIcon,
        current: true,
    },
    {
        name: 'admin.properties.index.head',
        route: PropertyController.index.url(),
        icon: HomeIcon,
        current: false,
    },
    {
        name: 'admin.images.index.head',
        route: ImageController.index.url(),
        icon: PhotoIcon,
        current: false,
    },
    {
        name: 'admin.pricing_details.index.head',
        route: PricingDetailController.index.url(),
        icon: CurrencyDollarIcon,
        current: false,
    },
    {
        name: 'admin.amenities.index.head',
        route: AmenityController.index.url(),
        icon: GiftIcon,
        current: false,
    },
    {
        name: 'admin.property_messages.index.head',
        route: PropertyMessageController.index.url(),
        icon: EnvelopeIcon,
        current: false,
    },
    {
        name: 'admin.inquiries.index.head',
        route: InquiryController.index.url(),
        icon: InboxIcon,
        current: false,
    },
    {
        name: 'admin.contact_messages.index.head',
        route: ContactMessageController.index.url(),
        icon: InboxStackIcon,
        current: false,
    },
    {
        name: 'admin.subscribers.index.head',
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
        const page = usePage();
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
                    current: item.route === DashboardController.url(),
                }),
            );
        }

        return mapped;
    },
);
</script>

<template>
    <MobileSidebar v-model:open="isOpen" :items="items" />
    <DesktopSidebar :items="items" />
</template>
