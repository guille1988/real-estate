import { IndexPropertyInterface } from '@/Types/Admin/Interfaces/IndexPropertyInterface';
import { PaginationLinksInterface } from '@/Types/Admin/Interfaces/PaginationLinksInterface';

export interface IndexPropertyPaginatedInterface {
    data: IndexPropertyInterface[];
    links: PaginationLinksInterface[];
    from: number;
    lastPage: number;
    nextPageUrl: string;
    prevPageUrl: null | string;
    to: number;
    total: number;
}
