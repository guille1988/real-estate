<?php

declare(strict_types=1);

namespace App\Extensions\Head;

use App\Enums\PageEnum;
use App\Extensions\Head\Contracts\PageHeadContract;
use App\Extensions\Head\Heads\PricingDetailHead;
use App\Extensions\Head\Heads\PropertyHead;

final class PageHeads
{
    /** @return non-empty-string|class-string<PageHeadContract>|null */
    public function getHead(PageEnum $page): ?string
    {
        return match ($page) {
            PageEnum::About => __('about.head'),
            PageEnum::Contact => __('contact.head'),
            PageEnum::Error => null,
            PageEnum::Home => __('home.head'),
            PageEnum::Properties => __('properties.head'),
            PageEnum::PropertyDetails => PropertyHead::class,
            PageEnum::Services => __('services.head'),

            PageEnum::AdminDashboard => __('admin.dashboard.head'),
            PageEnum::AdminLogin => __('admin.auth.head'),
            PageEnum::AdminTwoFactorChallenge => __('admin.two_factor_challenge.head'),
            PageEnum::AdminConfirmPassword => __('admin.confirm_password.head'),
            PageEnum::AdminProfile => __('admin.profile.head'),

            PageEnum::AdminPropertiesIndex => __('admin.properties.index.head'),
            PageEnum::AdminPropertiesCreate => __('admin.properties.create.head'),
            PageEnum::AdminPropertiesEdit => __('admin.properties.edit.head'),
            PageEnum::AdminPropertiesShow => PropertyHead::class,

            PageEnum::AdminImagesIndex => __('admin.images.index.head'),
            PageEnum::AdminImagesCreate => __('admin.images.create.head'),

            PageEnum::AdminPricingDetailsIndex => __('admin.pricing_details.index.head'),
            PageEnum::AdminPricingDetailsCreate => __('admin.pricing_details.create.head'),
            PageEnum::AdminPricingDetailsShow => PricingDetailHead::class,
            PageEnum::AdminPricingDetailsEdit => __('admin.pricing_details.edit.head'),

            PageEnum::AdminAmenitiesIndex => __('admin.amenities.index.head'),
            PageEnum::AdminAmenitiesCreate => __('admin.amenities.create.head'),
            PageEnum::AdminAmenitiesShow => __('admin.amenities.show.head'),
            PageEnum::AdminAmenitiesEdit => __('admin.amenities.edit.head'),

            PageEnum::AdminPropertyMessagesIndex => __('admin.property_messages.index.head'),
            PageEnum::AdminPropertyMessagesShow => __('admin.property_messages.show.head'),

            PageEnum::AdminInquiriesIndex => __('admin.inquiries.index.head'),
            PageEnum::AdminInquiriesShow => __('admin.inquiries.show.head'),

            PageEnum::AdminContactMessagesIndex => __('admin.contact_messages.index.head'),
            PageEnum::AdminContactMessagesShow => __('admin.contact_messages.show.head'),

            PageEnum::AdminSubscribersIndex => __('admin.subscribers.index.head'),
        };
    }
}
