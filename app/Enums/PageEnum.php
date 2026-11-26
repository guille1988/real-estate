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

    // Admin pages.
    case AdminDashboard = 'Admin/Dashboard';
    case AdminLogin = 'Admin/Login';
    case AdminProfile = 'Admin/Profile';

    case AdminPropertiesIndex = 'Admin/Properties/Index';
    case AdminPropertiesCreate = 'Admin/Properties/Create';
    case AdminPropertiesEdit = 'Admin/Properties/Edit';
    case AdminPropertiesShow = 'Admin/Properties/Show';

    case AdminImagesIndex = 'Admin/Images/Index';
    case AdminImagesCreate = 'Admin/Images/Create';
    case AdminImagesEdit = 'Admin/Images/Edit';

    case AdminPricingDetailsIndex = 'Admin/PricingDetails/Index';
    case AdminPricingDetailsCreate = 'Admin/PricingDetails/Create';
    case AdminPricingDetailsShow = 'Admin/PricingDetails/Show';
    case AdminPricingDetailsEdit = 'Admin/PricingDetails/Edit';

    case AdminAmenitiesIndex = 'Admin/Amenities/Index';
    case AdminAmenitiesCreate = 'Admin/Amenities/Create';
    case AdminAmenitiesShow = 'Admin/Amenities/Show';
    case AdminAmenitiesEdit = 'Admin/Amenities/Edit';

    case AdminPropertyMessagesIndex = 'Admin/PropertyMessages/Index';
    case AdminPropertyMessagesShow = 'Admin/PropertyMessages/Show';

    case AdminInquiriesIndex = 'Admin/Inquiries/Index';
    case AdminInquiriesShow = 'Admin/Inquiries/Show';

    case AdminContactMessagesIndex = 'Admin/ContactMessages/Index';
    case AdminContactMessagesShow = 'Admin/ContactMessages/Show';

    case AdminSubscribersIndex = 'Admin/Subscribers/Index';
}
