import type { AuthInterface } from '@/types/app/interfaces/AuthInterface';
import type { GlobalAssetsInterface } from '@/types/app/interfaces/GlobalAssetsInterface';
import type { TurnstileInterface } from '@/types/app/interfaces/TurnstileInterface';

declare global {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME?: string;
    }

    interface Window {
        turnstile?: TurnstileInterface;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            auth: AuthInterface;
            globalAssets: GlobalAssetsInterface;
            captchaSiteKey: string;
            [key: string]: unknown;
        };
    }
}
