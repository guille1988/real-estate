<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import type { Ref } from 'vue';
import { ref, watch } from 'vue';

import AboutController from '@/actions/App/Http/Controllers/AboutController';
import AppearanceController from '@/actions/App/Http/Controllers/AppearanceController';
import ContactController from '@/actions/App/Http/Controllers/ContactController';
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import PropertyController from '@/actions/App/Http/Controllers/PropertyController';
import ServiceController from '@/actions/App/Http/Controllers/ServiceController';
import RealEstateIcon from '@/components/icons/RealEstateIcon.vue';
import TurtleIcon from '@/components/icons/TurtleIcon.vue';
import AppearanceSwitcher from '@/components/shared/appearance/AppearanceSwitcher.vue';
import LocaleSwitcher from '@/components/shared/locale/LocaleSwitcher.vue';
import { appName } from '@/lib/appName';
import { t } from '@/lib/translations';
import { update } from '@/routes/locale';
import { PageEnum } from '@/types/app/enums/PageEnum';
import type { NavigationPagesInterface } from '@/types/app/interfaces/NavigationPagesInterface';

const navigationPages: NavigationPagesInterface[] = [
    {
        name: 'layout.nav.home',
        url: HomeController.url(),
        page: PageEnum.Home,
    },
    {
        name: 'layout.nav.about',
        url: AboutController.url(),
        page: PageEnum.About,
    },
    {
        name: 'layout.nav.properties',
        url: PropertyController.index.url(),
        page: PageEnum.Properties,
    },
    {
        name: 'layout.nav.services',
        url: ServiceController.url(),
        page: PageEnum.Services,
    },
];

const mobileMenuOpened: Ref<boolean> = ref<boolean>(false);

const toggleMobileMenu = (): void => {
    mobileMenuOpened.value = !mobileMenuOpened.value;
};

const closeMobileMenu = (): void => {
    mobileMenuOpened.value = false;
};

watch((): string => usePage().url, closeMobileMenu);

const isPage = (page: PageEnum): boolean => usePage().component === page;
const isNotPage = (page: PageEnum): boolean => !isPage(page);
</script>

<template>
    <header class="bg-canvas py-6 text-ink">
        <div class="container mx-auto flex items-center justify-between px-4">
            <div class="flex items-center">
                <Link
                    prefetch
                    :href="HomeController.url()"
                    class="flex items-center"
                >
                    <RealEstateIcon />
                    <span class="ml-4 text-xl font-bold">{{ appName }}</span>
                </Link>
            </div>

            <nav class="hidden lg:block">
                <ul class="flex space-x-8">
                    <li
                        v-for="navigationPage in navigationPages"
                        :key="navigationPage.name"
                    >
                        <Link
                            prefetch
                            :href="navigationPage.url"
                            class="rounded px-3 py-2 transition-colors hover:text-purple-600 dark:hover:text-purple-400"
                            :class="{
                                'border-b-2 border-purple-600 bg-canvas dark:shadow-[0_0_10px_rgba(0,0,0,0.5)]':
                                    isPage(navigationPage.page),
                            }"
                        >
                            {{ t(navigationPage.name) }}
                        </Link>
                    </li>
                </ul>
            </nav>

            <div class="flex items-center gap-x-3 lg:gap-x-4">
                <div class="flex items-center gap-x-1">
                    <AppearanceSwitcher
                        :url="AppearanceController.update.url()"
                    />
                    <LocaleSwitcher :url="update.url()" />
                </div>
                <Link
                    prefetch
                    :href="ContactController.index.url()"
                    class="hidden rounded-md bg-purple-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:text-black lg:block"
                    :class="{
                        'pointer-events-none opacity-0': isPage(
                            PageEnum.Contact,
                        ),
                    }"
                >
                    {{ t('layout.nav.contact') }}
                </Link>
                <button
                    @click="toggleMobileMenu"
                    class="focus:outline-hidden lg:hidden"
                    :aria-label="t('layout.nav.toggle_menu')"
                >
                    <TurtleIcon :mobile-menu-opened="mobileMenuOpened" />
                </button>
            </div>
        </div>

        <div v-show="mobileMenuOpened" class="lg:hidden">
            <div
                class="container mx-auto bg-shade-neutral-900 px-4 py-4 transition-all duration-300 ease-in-out"
            >
                <ul class="flex flex-col space-y-4">
                    <li
                        v-for="navigationPage in navigationPages"
                        :key="navigationPage.name"
                    >
                        <Link
                            prefetch
                            :href="navigationPage.url"
                            class="block rounded px-3 py-2 transition-colors hover:text-purple-600 dark:hover:text-purple-400"
                            :class="{
                                'border-l-4 border-purple-600 bg-canvas pl-4 dark:shadow-[0_0_10px_rgba(0,0,0,0.5)]':
                                    isPage(navigationPage.page),
                            }"
                            @click="closeMobileMenu"
                        >
                            {{ t(navigationPage.name) }}
                        </Link>
                    </li>
                    <li v-if="isNotPage(PageEnum.Contact)">
                        <Link
                            prefetch
                            :href="ContactController.index.url()"
                            class="block w-full rounded-md bg-purple-600 px-6 py-2 text-center text-sm font-medium text-white transition-colors hover:text-black"
                            @click="closeMobileMenu"
                        >
                            {{ t('layout.nav.contact') }}
                        </Link>
                    </li>
                </ul>
            </div>
        </div>
    </header>
</template>
