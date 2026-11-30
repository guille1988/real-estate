export interface InquireFormInterface {
    [key: string]: boolean | string;
    firstName: string;
    lastName: string;
    email: string;
    phone: string;
    message: string;
    termsAgreed: boolean;
    captchaToken: string;
}
