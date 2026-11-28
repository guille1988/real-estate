import type { IndexPropertyInterface } from '@/types/app/interfaces/IndexPropertyInterface';

export interface IndexPropertyPaginatedInterface {
    data: IndexPropertyInterface[];
    currentPage: number;
    perPage: number;
    total: number;
}
