import { IndexContactMessageInterface } from '@/Types/Admin/Interfaces/IndexContactMessageInterface';
import { PaginationLinksInterface } from '@/Types/Admin/Interfaces/PaginationLinksInterface';

export interface IndexContactMessagePaginatedInterface {
    data: IndexContactMessageInterface[];
    links: PaginationLinksInterface[];
    from: number;
    lastPage: number;
    nextPageUrl: string;
    prevPageUrl: null | string;
    to: number;
    total: number;
}
