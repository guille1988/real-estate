<template>
    <nav class="flex flex-1 flex-col">
        <ul role="list" class="flex flex-1 flex-col gap-y-7">
            <li>
                <ul role="list" class="-mx-2 space-y-1">
                    <li v-for="item in items" :key="item.name">
                        <Link
                            :href="item.route"
                            :class="[
                                item.current
                                    ? 'bg-purple-950/25 text-white'
                                    : 'text-purple-100 hover:bg-purple-950/25 hover:text-white',
                                'group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold',
                            ]"
                        >
                            <component
                                :is="item.icon"
                                :class="[
                                    item.current
                                        ? 'text-white'
                                        : 'text-purple-100 group-hover:text-white',
                                    'size-6 shrink-0',
                                ]"
                                aria-hidden="true"
                            />
                            {{ item.name }}
                        </Link>
                    </li>
                </ul>
            </li>
            <li class="mt-auto">
                <div class="text-xs/6 font-semibold text-purple-200">
                    System
                </div>
                <ul role="list" class="-mx-2 mt-2 space-y-1">
                    <li>
                        <a
                            :href="HomeController.index.url()"
                            target="_blank"
                            rel="noopener"
                            class="group flex items-center gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-purple-100 hover:bg-purple-950/25 hover:text-white"
                        >
                            <QueueListIcon
                                class="size-6 shrink-0 text-purple-100 group-hover:text-white"
                                aria-hidden="true"
                            />
                            Queue Monitor
                            <ArrowTopRightOnSquareIcon
                                class="ml-auto size-4 shrink-0 text-purple-200 group-hover:text-white"
                                aria-hidden="true"
                            />
                            <span class="sr-only"
                                >(opens Horizon in a new tab)</span
                            >
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</template>

<script setup lang="ts">
import HomeController from '@/Routes/actions/Laravel/Horizon/Http/Controllers/HomeController';
import type { SidebarNavigationInterface } from '@/Types/Admin/Interfaces/SidebarNavigationInterface';
import {
    ArrowTopRightOnSquareIcon,
    QueueListIcon,
} from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

defineProps<{ items: SidebarNavigationInterface[] }>();
</script>
