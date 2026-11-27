import { IndexSubscriberInterface } from '@/Types/Admin/Interfaces/IndexSubscriberInterface';
import { PaginationLinksInterface } from '@/Types/Admin/Interfaces/PaginationLinksInterface';

export interface IndexSubscriberPaginatedInterface {
    data: IndexSubscriberInterface[];
    links: PaginationLinksInterface[];
    from: number;
    lastPage: number;
    nextPageUrl: string;
    prevPageUrl: null | string;
    to: number;
    total: number;
}
