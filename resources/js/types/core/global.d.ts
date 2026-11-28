import type { PageProps as InertiaPageProps } from '@inertiajs/core';

import type { PageProps as AppPageProps } from './';

declare global {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME?: string;
    }
}

declare module '@inertiajs/core' {
    interface PageProps extends InertiaPageProps, AppPageProps {}
}
