import type { UserInterface } from '@/types/app/interfaces/UserInterface';

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: UserInterface;
    };
};
