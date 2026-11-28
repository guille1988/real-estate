import type { PricingDetailInterface } from './PricingDetailInterface';

export interface PricingCardInterface {
    category: string;
    details: PricingDetailInterface[];
}
