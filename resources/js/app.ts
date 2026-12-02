import '../css/app.css';
import type { GlobalEvent, Page, SharedPageProps } from '@inertiajs/core';
import { createInertiaApp, router } from '@inertiajs/vue3';
import type { App, Component, DefineComponent } from 'vue';
import Vue3Toastify from 'vue3-toastify';

import 'vue3-toastify/dist/index.css';

import {
    followSystemAppearance,
    syncAppearance,
} from '@/composables/useAppearance';
import AdminLayout from '@/layouts/AdminLayout.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { loadTranslations } from '@/lib/translations';

/*
 * The Inertia plugin of Vite builds the SSR server from this same file. The toasts
 * only exist in the browser, so the server leaves them out.
 */
void createInertiaApp({
    serverHead: true,
    /*
     * Inertia waits for this before it shows any page, the first one, every visit and the
     * render of the server, so the page downloads the file of its language beside its own
     * and is never shown before its texts arrive.
     */
    resolve: async (
        name: string,
        page?: Page<SharedPageProps>,
    ): Promise<DefineComponent> => {
        const pages: Record<
            string,
            () => Promise<{ default: DefineComponent }>
        > = import.meta.glob<{ default: DefineComponent }>('./pages/**/*.vue');

        const loadPage = pages[`./pages/${name}.vue`];

        if (loadPage === undefined || page === undefined) {
            throw new Error(`Page not found: ${name}`);
        }

        const [module] = await Promise.all([
            loadPage(),
            loadTranslations(page.props.locale),
        ]);

        return module.default;
    },
    layout: (name: string): Component | null => {
        switch (true) {
            case name === 'admin/Login':
            case name === 'admin/TwoFactorChallenge':
            case name === 'Error':
                return null;
            case name.startsWith('admin/'):
                return AdminLayout;
            default:
                return PublicLayout;
        }
    },
    withApp: (
        app: App,
        { ssr, page }: { ssr: boolean; page: Page<SharedPageProps> },
    ): void => {
        if (ssr) {
            return;
        }

        app.use(Vue3Toastify, {
            theme: 'colored',
            position: 'top-right',
            autoClose: 2500,
            closeOnClick: true,
            pauseOnHover: true,
            pauseOnFocusLoss: true,
            draggable: true,
            hideProgressBar: false,
        });

        followSystemAppearance(page.props.appearance);

        /*
         * The server writes the language and paints the appearance of the first page; a visit
         * that brings others, like one from the public site to the panel, applies them here.
         */
        router.on('success', (event: GlobalEvent<'success'>): void => {
            document.documentElement.lang = event.detail.page.props.locale;
            syncAppearance(event.detail.page.props.appearance);
        });
    },
    progress: {
        color: '#4B5563',
    },
});
