<?php

declare(strict_types=1);

namespace App\Enums;

enum PageEnum: string
{
    case About = 'About';
    case Contact = 'Contact';
    case Error = 'Error';
    case Home = 'Home';
    case Properties = 'Properties';
    case PropertyDetails = 'PropertyDetails';
    case Services = 'Services';

    case AdminDashboard = 'admin/Dashboard';
    case AdminLogin = 'admin/Login';
    case AdminTwoFactorChallenge = 'admin/TwoFactorChallenge';
    case AdminConfirmPassword = 'admin/ConfirmPassword';
    case AdminProfile = 'admin/Profile';

    case AdminPropertiesIndex = 'admin/properties/Index';
    case AdminPropertiesCreate = 'admin/properties/Create';
    case AdminPropertiesEdit = 'admin/properties/Edit';
    case AdminPropertiesShow = 'admin/properties/Show';

    case AdminImagesIndex = 'admin/images/Index';
    case AdminImagesCreate = 'admin/images/Create';

    case AdminPricingDetailsIndex = 'admin/pricing-details/Index';
    case AdminPricingDetailsCreate = 'admin/pricing-details/Create';
    case AdminPricingDetailsShow = 'admin/pricing-details/Show';
    case AdminPricingDetailsEdit = 'admin/pricing-details/Edit';

    case AdminAmenitiesIndex = 'admin/amenities/Index';
    case AdminAmenitiesCreate = 'admin/amenities/Create';
    case AdminAmenitiesShow = 'admin/amenities/Show';
    case AdminAmenitiesEdit = 'admin/amenities/Edit';

    case AdminPropertyMessagesIndex = 'admin/property-messages/Index';
    case AdminPropertyMessagesShow = 'admin/property-messages/Show';

    case AdminInquiriesIndex = 'admin/inquiries/Index';
    case AdminInquiriesShow = 'admin/inquiries/Show';

    case AdminContactMessagesIndex = 'admin/contact-messages/Index';
    case AdminContactMessagesShow = 'admin/contact-messages/Show';

    case AdminSubscribersIndex = 'admin/subscribers/Index';

    /**
     * The fixed images the page shows, under the name of each file.
     *
     * @return array<string, string>
     */
    public function getAssetUrls(): array
    {
        $assets = match ($this) {
            self::Home => [AssetEnum::BlueBuilding],
            self::About => [AssetEnum::House],
            self::Contact => [
                AssetEnum::Office,
                AssetEnum::Team,
                AssetEnum::WorkingTeam,
                AssetEnum::TeamManPortrait,
                AssetEnum::TeamWomanPortrait,
                AssetEnum::Handshake,
            ],
            default => [],
        };

        return AssetEnum::getUrls(...$assets);
    }
}
