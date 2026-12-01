import type { TranslationKeyType } from '@/types/app/types/TranslationKeyType';

// The name each filter of the tables of the panel shows, under the key of the query it writes.
export const filterLabels: Record<string, TranslationKeyType> = {
    bathrooms: 'shared.filters.bathrooms',
    bedrooms: 'shared.filters.bedrooms',
    type: 'shared.filters.type',
    location: 'shared.filters.location',
    isFeatured: 'shared.filters.is_featured',
    isDefault: 'shared.filters.is_default',
    category: 'shared.filters.category',
    propertyType: 'shared.filters.property_type',
    read: 'shared.filters.read',
    budget: 'shared.filters.budget',
    inquiryType: 'shared.filters.inquiry_type',
    source: 'shared.filters.source',
};
