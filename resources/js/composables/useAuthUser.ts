import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { ComputedRef } from 'vue';

import type { UserInterface } from '@/types/app/interfaces/UserInterface';

export function useAuthUser(): ComputedRef<UserInterface> {
    const page = usePage();

    return computed((): UserInterface => {
        const user: UserInterface | null = page.props.auth.user;

        if (user === null) {
            throw new Error(
                'This part of the app is only shown to a signed-in user.',
            );
        }

        return user;
    });
}
