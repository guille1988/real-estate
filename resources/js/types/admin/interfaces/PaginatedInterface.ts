import type { PaginationLinksInterface } from '@/types/admin/interfaces/PaginationLinksInterface';

export interface PaginatedInterface<T> {
    data: T[];
    links: PaginationLinksInterface[];
    from: number | null;
    lastPage: number;
    nextPageUrl: string | null;
    prevPageUrl: string | null;
    to: number | null;
    total: number;
}
