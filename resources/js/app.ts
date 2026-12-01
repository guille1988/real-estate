import '../css/app.css';
import type { GlobalEvent } from '@inertiajs/core';
import { createInertiaApp, router } from '@inertiajs/vue3';
import type { App, Component } from 'vue';
import Vue3Toastify from 'vue3-toastify';

import 'vue3-toastify/dist/index.css';

import {
    followSystemAppearance,
    syncAppearance,
} from '@/composables/useAppearance';
import AdminLayout from '@/layouts/AdminLayout.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';

/*
 * The Inertia plugin of Vite finds the pages and builds the SSR server from this
 * same file. The toasts only exist in the browser, so the server leaves them out.
 */
void createInertiaApp({
    serverHead: true,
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
    withApp: (app: App, { ssr }: { ssr: boolean }): void => {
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

        followSystemAppearance();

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
