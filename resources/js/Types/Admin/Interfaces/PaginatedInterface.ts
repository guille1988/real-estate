import type { PaginationLinksInterface } from '@/Types/Admin/Interfaces/PaginationLinksInterface';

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
