import type { AmenityInterface } from '@/types/admin/interfaces/AmenityInterface';

export interface StoreAmenityInterface {
    [key: string]: null | string | AmenityInterface[];
    property: string | null;
    amenities: AmenityInterface[];
}
