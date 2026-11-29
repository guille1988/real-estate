import '../css/app.css';
import { createInertiaApp } from '@inertiajs/vue3';
import type { App, Component } from 'vue';
import Vue3Toastify from 'vue3-toastify';

import 'vue3-toastify/dist/index.css';

import AdminLayout from '@/layouts/AdminLayout.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';

const appName: string = import.meta.env.VITE_APP_NAME ?? 'Laravel';

/*
 * The Inertia plugin of Vite finds the pages and builds the SSR server from this
 * same file. The toasts only exist in the browser, so the server leaves them out.
 */
void createInertiaApp({
    title: (title: string): string =>
        title === '' ? appName : `${title} - ${appName}`,
    // The login and the error page stand alone; the panel and the public site keep their layout mounted between pages.
    layout: (name: string): Component | null => {
        switch (true) {
            case name === 'admin/Login':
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
    },
    progress: {
        color: '#4B5563',
    },
});
