export interface UpdatePropertyInterface {
    [key: string]: null | boolean | number | string;
    caption: string;
    title: string;
    description: string;
    address: string;
    type: string | null;
    location: string | null;
    bathrooms: number | null;
    bedrooms: number | null;
    area: number | null;
    price: number | null;
    isFeatured: boolean;
}
