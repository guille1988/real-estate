import { IndexAmenityInterface } from '@/Types/Admin/Interfaces/IndexAmenityInterface';
import { PaginationLinksInterface } from '@/Types/Admin/Interfaces/PaginationLinksInterface';

export interface IndexAmenitiesPaginatedInterface {
    data: IndexAmenityInterface[];
    links: PaginationLinksInterface[];
    from: number;
    lastPage: number;
    nextPageUrl: string;
    prevPageUrl: null | string;
    to: number;
    total: number;
}
