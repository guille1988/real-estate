import { OfficeLocationTypeEnum } from '@/types/app/enums/OfficeLocationTypeEnum';
import type { OfficeLocationTypeInterface } from '@/types/app/interfaces/OfficeLocationTypeInterface';

// Each tab of the office locations, with the offices it shows, in the order it shows them.
export const officeLocationTypes: OfficeLocationTypeInterface[] = [
    {
        value: OfficeLocationTypeEnum.All,
        label: 'contact.offices.all',
        offices: ['main', 'regional', 'international'],
    },
    {
        value: OfficeLocationTypeEnum.Regional,
        label: 'contact.offices.regional',
        offices: ['main', 'regional'],
    },
    {
        value: OfficeLocationTypeEnum.International,
        label: 'contact.offices.international',
        offices: ['international'],
    },
];
