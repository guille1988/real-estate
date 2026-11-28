import type { ContactMessageInquiryTypeEnum } from '@/Types/App/Enums/ContactMessageInquiryTypeEnum';
import type { ContactMessageSourceEnum } from '@/Types/App/Enums/ContactMessageSourceEnum';

export interface IndexContactMessageInterface {
    uuid: string;
    firstName: string;
    lastName: string;
    email: string;
    phone: string;
    inquiryType: ContactMessageInquiryTypeEnum;
    source: ContactMessageSourceEnum;
    readAt: null | string;
}
