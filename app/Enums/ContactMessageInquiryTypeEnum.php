<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum ContactMessageInquiryTypeEnum: string
{
    use TravelsToFrontend;

    case Buy = 'buy';
    case Sell = 'sell';
    case Rent = 'rent';
    case Other = 'other';
}
