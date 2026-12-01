import { ResourceEnum } from '@/types/admin/enums/ResourceEnum';
import type { ResourceLabelsInterface } from '@/types/admin/interfaces/ResourceLabelsInterface';

// What the actions of a row of the panel say about the record they act on.
export const resourceLabels: Record<ResourceEnum, ResourceLabelsInterface> = {
    [ResourceEnum.Property]: {
        show: 'admin.resources.property.show',
        edit: 'admin.resources.property.edit',
        delete: 'admin.resources.property.delete',
        deleted: 'admin.resources.property.deleted',
    },
    [ResourceEnum.Image]: {
        show: 'admin.resources.image.show',
        edit: 'admin.resources.image.edit',
        delete: 'admin.resources.image.delete',
        deleted: 'admin.resources.image.deleted',
    },
    [ResourceEnum.PricingDetail]: {
        show: 'admin.resources.pricing_detail.show',
        edit: 'admin.resources.pricing_detail.edit',
        delete: 'admin.resources.pricing_detail.delete',
        deleted: 'admin.resources.pricing_detail.deleted',
    },
    [ResourceEnum.Amenity]: {
        show: 'admin.resources.amenity.show',
        edit: 'admin.resources.amenity.edit',
        delete: 'admin.resources.amenity.delete',
        deleted: 'admin.resources.amenity.deleted',
    },
    [ResourceEnum.PropertyMessage]: {
        show: 'admin.resources.property_message.show',
        edit: 'admin.resources.property_message.edit',
        delete: 'admin.resources.property_message.delete',
        deleted: 'admin.resources.property_message.deleted',
    },
    [ResourceEnum.Inquiry]: {
        show: 'admin.resources.inquiry.show',
        edit: 'admin.resources.inquiry.edit',
        delete: 'admin.resources.inquiry.delete',
        deleted: 'admin.resources.inquiry.deleted',
    },
    [ResourceEnum.ContactMessage]: {
        show: 'admin.resources.contact_message.show',
        edit: 'admin.resources.contact_message.edit',
        delete: 'admin.resources.contact_message.delete',
        deleted: 'admin.resources.contact_message.deleted',
    },
    [ResourceEnum.Subscriber]: {
        show: 'admin.resources.subscriber.show',
        edit: 'admin.resources.subscriber.edit',
        delete: 'admin.resources.subscriber.delete',
        deleted: 'admin.resources.subscriber.deleted',
    },
};
