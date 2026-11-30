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
            PageEnum::About => 'About Us',
            PageEnum::Contact => 'Contact Us',
            PageEnum::Error => null,
            PageEnum::Home => 'Home',
            PageEnum::Properties => 'Properties',
            PageEnum::PropertyDetails => PropertyHead::class,
            PageEnum::Services => 'Services',

            PageEnum::AdminDashboard => 'Dashboard',
            PageEnum::AdminLogin => 'Log in',
            PageEnum::AdminTwoFactorChallenge => 'Two-factor authentication',
            PageEnum::AdminConfirmPassword => 'Confirm your password',
            PageEnum::AdminProfile => 'Profile',

            PageEnum::AdminPropertiesIndex => 'Properties',
            PageEnum::AdminPropertiesCreate => 'New property',
            PageEnum::AdminPropertiesEdit => 'Edit property',
            PageEnum::AdminPropertiesShow => PropertyHead::class,

            PageEnum::AdminImagesIndex => 'Images',
            PageEnum::AdminImagesCreate => 'Upload images',

            PageEnum::AdminPricingDetailsIndex => 'Pricing details',
            PageEnum::AdminPricingDetailsCreate => 'New pricing detail',
            PageEnum::AdminPricingDetailsShow => PricingDetailHead::class,
            PageEnum::AdminPricingDetailsEdit => 'Edit pricing detail',

            PageEnum::AdminAmenitiesIndex => 'Amenities',
            PageEnum::AdminAmenitiesCreate => 'New amenity',
            PageEnum::AdminAmenitiesShow => 'Amenity',
            PageEnum::AdminAmenitiesEdit => 'Edit amenity',

            PageEnum::AdminPropertyMessagesIndex => 'Property messages',
            PageEnum::AdminPropertyMessagesShow => 'Property message',

            PageEnum::AdminInquiriesIndex => 'Inquiries',
            PageEnum::AdminInquiriesShow => 'Inquiry',

            PageEnum::AdminContactMessagesIndex => 'Contact messages',
            PageEnum::AdminContactMessagesShow => 'Contact message',

            PageEnum::AdminSubscribersIndex => 'Subscribers',
        };
    }
}
