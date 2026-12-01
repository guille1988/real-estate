import type { OfficeKeyType } from '@/types/app/types/OfficeKeyType';

export interface OfficeLocationInterface {
    key: OfficeKeyType;
    title: string;
    address: string;
    description: string;
    email: string;
    phone: string;
    location: string;
    url: string;
}
