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
            PageEnum::About => __('heads.about'),
            PageEnum::Contact => __('heads.contact'),
            PageEnum::Error => null,
            PageEnum::Home => __('heads.home'),
            PageEnum::Properties => __('heads.properties'),
            PageEnum::PropertyDetails => PropertyHead::class,
            PageEnum::Services => __('heads.services'),

            PageEnum::AdminDashboard => __('heads.admin_dashboard'),
            PageEnum::AdminLogin => __('heads.admin_login'),
            PageEnum::AdminTwoFactorChallenge => __('heads.admin_two_factor_challenge'),
            PageEnum::AdminConfirmPassword => __('heads.admin_confirm_password'),
            PageEnum::AdminProfile => __('heads.admin_profile'),

            PageEnum::AdminPropertiesIndex => __('heads.admin_properties_index'),
            PageEnum::AdminPropertiesCreate => __('heads.admin_properties_create'),
            PageEnum::AdminPropertiesEdit => __('heads.admin_properties_edit'),
            PageEnum::AdminPropertiesShow => PropertyHead::class,

            PageEnum::AdminImagesIndex => __('heads.admin_images_index'),
            PageEnum::AdminImagesCreate => __('heads.admin_images_create'),

            PageEnum::AdminPricingDetailsIndex => __('heads.admin_pricing_details_index'),
            PageEnum::AdminPricingDetailsCreate => __('heads.admin_pricing_details_create'),
            PageEnum::AdminPricingDetailsShow => PricingDetailHead::class,
            PageEnum::AdminPricingDetailsEdit => __('heads.admin_pricing_details_edit'),

            PageEnum::AdminAmenitiesIndex => __('heads.admin_amenities_index'),
            PageEnum::AdminAmenitiesCreate => __('heads.admin_amenities_create'),
            PageEnum::AdminAmenitiesShow => __('heads.admin_amenities_show'),
            PageEnum::AdminAmenitiesEdit => __('heads.admin_amenities_edit'),

            PageEnum::AdminPropertyMessagesIndex => __('heads.admin_property_messages_index'),
            PageEnum::AdminPropertyMessagesShow => __('heads.admin_property_messages_show'),

            PageEnum::AdminInquiriesIndex => __('heads.admin_inquiries_index'),
            PageEnum::AdminInquiriesShow => __('heads.admin_inquiries_show'),

            PageEnum::AdminContactMessagesIndex => __('heads.admin_contact_messages_index'),
            PageEnum::AdminContactMessagesShow => __('heads.admin_contact_messages_show'),

            PageEnum::AdminSubscribersIndex => __('heads.admin_subscribers_index'),
        };
    }
}
