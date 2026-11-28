import type { AmenityInterface } from '@/Types/Admin/Interfaces/AmenityInterface';

export interface StoreAmenityInterface {
    [key: string]: null | string | AmenityInterface[];
    property: string | null;
    amenities: AmenityInterface[];
}
