import { IndexInquiryInterface } from '@/Types/Admin/Interfaces/IndexInquiryInterface';
import { PaginationLinksInterface } from '@/Types/Admin/Interfaces/PaginationLinksInterface';

export interface IndexInquiriesPaginatedInterface {
    data: IndexInquiryInterface[];
    links: PaginationLinksInterface[];
    from: number;
    lastPage: number;
    nextPageUrl: string;
    prevPageUrl: null | string;
    to: number;
    total: number;
}
