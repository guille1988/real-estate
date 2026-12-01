import type { AppearanceEnum } from '@/types/app/enums/AppearanceEnum';
import type { LocaleEnum } from '@/types/app/enums/LocaleEnum';
import type { AuthInterface } from '@/types/app/interfaces/AuthInterface';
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
            captchaSiteKey: string;
            locale: LocaleEnum;
            appearance: AppearanceEnum;
            [key: string]: unknown;
        };
    }
}
