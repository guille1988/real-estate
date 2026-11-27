import { IndexPropertyMessageInterface } from '@/Types/Admin/Interfaces/IndexPropertyMessageInterface';
import { PaginationLinksInterface } from '@/Types/Admin/Interfaces/PaginationLinksInterface';

export interface IndexPropertyMessagePaginatedInterface {
    data: IndexPropertyMessageInterface[];
    links: PaginationLinksInterface[];
    from: number;
    lastPage: number;
    nextPageUrl: string;
    prevPageUrl: null | string;
    to: number;
    total: number;
}
