import type { ImageInterface } from '@/types/admin/interfaces/ImageInterface';

export interface StoreImageInterface {
    [key: string]: null | string | ImageInterface[];
    property: string | null;
    images: ImageInterface[];
}
