import type { ContactMessageInquiryTypeEnum } from '@/types/app/enums/ContactMessageInquiryTypeEnum';
import type { ContactMessageSourceEnum } from '@/types/app/enums/ContactMessageSourceEnum';

export interface LetsConnectFormInterface {
    [key: string]: null | boolean | string;
    firstName: string;
    lastName: string;
    email: string;
    phone: string;
    inquiryType: ContactMessageInquiryTypeEnum | null;
    source: ContactMessageSourceEnum | null;
    message: string;
    termsAgreed: boolean;
    captchaToken: string;
}
