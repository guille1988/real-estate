<script setup lang="ts">
import { ArrowUpRightIcon } from '@heroicons/vue/16/solid';
import { QueueListIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

import HomeController from '@/actions/Laravel/Horizon/Http/Controllers/HomeController';
import { t } from '@/lib/translations';
import type { SidebarNavigationInterface } from '@/types/admin/interfaces/SidebarNavigationInterface';

defineProps<{ items: SidebarNavigationInterface[] }>();
</script>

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
                                    ? 'bg-purple-100 text-purple-700 dark:bg-purple-600/25 dark:text-white'
                                    : 'text-shade-200 hover:bg-purple-50 hover:text-purple-700 dark:hover:bg-purple-600/15 dark:hover:text-white',
                                'group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold',
                            ]"
                        >
                            <component
                                :is="item.icon"
                                :class="[
                                    item.current
                                        ? 'text-purple-700 dark:text-white'
                                        : 'text-shade-400 group-hover:text-purple-700 dark:group-hover:text-white',
                                    'size-6 shrink-0',
                                ]"
                                aria-hidden="true"
                            />
                            {{ t(item.name) }}
                        </Link>
                    </li>
                </ul>
            </li>
            <li class="mt-auto">
                <div class="text-xs/6 font-semibold text-shade-400">
                    {{ t('admin.sidebar.system') }}
                </div>
                <ul role="list" class="-mx-2 mt-2 space-y-1">
                    <li>
                        <a
                            :href="HomeController.index.url()"
                            class="group flex items-center gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-shade-200 hover:bg-purple-50 hover:text-purple-700 dark:hover:bg-purple-600/15 dark:hover:text-white"
                        >
                            <QueueListIcon
                                class="size-6 shrink-0 text-shade-400 group-hover:text-purple-700 dark:group-hover:text-white"
                                aria-hidden="true"
                            />
                            <span class="flex items-center gap-x-1.5">
                                {{ t('admin.sidebar.queue_monitor') }}
                                <ArrowUpRightIcon
                                    class="size-4 text-purple-600 dark:text-purple-400"
                                    aria-hidden="true"
                                />
                                <span class="sr-only">{{
                                    t('admin.sidebar.outside_the_panel')
                                }}</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</template>
