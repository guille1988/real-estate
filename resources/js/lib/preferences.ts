import type { RequestPayload } from '@inertiajs/core';
import { router } from '@inertiajs/vue3';

// A preference shows on every page, so no page loaded ahead of the change may be reused.
export const savePreference = (
    url: string,
    preference: RequestPayload,
): void => {
    router.flushAll();

    router.put(url, preference, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: (): void => {
            router.flushAll();
        },
    });
};
