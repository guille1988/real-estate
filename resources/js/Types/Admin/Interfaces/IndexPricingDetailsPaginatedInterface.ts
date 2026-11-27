import { IndexPricingDetailInterface } from '@/Types/Admin/Interfaces/IndexPricingDetailInterface';
import { PaginationLinksInterface } from '@/Types/Admin/Interfaces/PaginationLinksInterface';

export interface IndexPricingDetailsPaginatedInterface {
    data: IndexPricingDetailInterface[];
    links: PaginationLinksInterface[];
    from: number;
    lastPage: number;
    nextPageUrl: string;
    prevPageUrl: null | string;
    to: number;
    total: number;
}
