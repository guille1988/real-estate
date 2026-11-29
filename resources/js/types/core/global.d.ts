import type { AuthInterface } from '@/types/app/interfaces/AuthInterface';
import type { GlobalAssetsInterface } from '@/types/app/interfaces/GlobalAssetsInterface';

declare global {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            auth: AuthInterface;
            globalAssets: GlobalAssetsInterface;
            [key: string]: unknown;
        };
    }
}
