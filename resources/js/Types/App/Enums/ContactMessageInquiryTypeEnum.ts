export enum ContactMessageInquiryTypeEnum {
    Buy = 'buy',
    Sell = 'sell',
    Rent = 'rent',
    Other = 'other',
}

export const ContactMessageInquiryTypeColors: Record<
    ContactMessageInquiryTypeEnum,
    string
> = {
    [ContactMessageInquiryTypeEnum.Buy]: 'green',
    [ContactMessageInquiryTypeEnum.Sell]: 'indigo',
    [ContactMessageInquiryTypeEnum.Rent]: 'yellow',
    [ContactMessageInquiryTypeEnum.Other]: 'purple',
};
