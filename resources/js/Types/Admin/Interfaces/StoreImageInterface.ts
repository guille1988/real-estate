import type { ImageInterface } from '@/Types/Admin/Interfaces/ImageInterface';

export interface StoreImageInterface {
    [key: string]: null | string | ImageInterface[];
    property: string | null;
    images: ImageInterface[];
}
