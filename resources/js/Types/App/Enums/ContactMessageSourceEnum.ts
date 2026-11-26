export enum ContactMessageSourceEnum {
    Search = 'search',
    Social = 'social',
    Referral = 'referral',
    Other = 'other',
}

export const ContactMessageSourceColors: Record<
    ContactMessageSourceEnum,
    string
> = {
    [ContactMessageSourceEnum.Search]: 'green',
    [ContactMessageSourceEnum.Social]: 'indigo',
    [ContactMessageSourceEnum.Referral]: 'yellow',
    [ContactMessageSourceEnum.Other]: 'purple',
};
