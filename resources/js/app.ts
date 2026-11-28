import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import type { App } from 'vue';
import Vue3Toastify from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';

const appName: string = import.meta.env.VITE_APP_NAME || 'Laravel';

/*
 * The Inertia plugin of Vite finds the pages and builds the SSR server from this
 * same file. The toasts only exist in the browser, so the server leaves them out.
 */
void createInertiaApp({
    title: (title: string): string =>
        title === '' ? appName : `${title} - ${appName}`,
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
