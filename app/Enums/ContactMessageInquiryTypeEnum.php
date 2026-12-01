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

    public function title(): string
    {
        return match ($this) {
            self::Buy => __('enums.inquiry_types.buy'),
            self::Sell => __('enums.inquiry_types.sell'),
            self::Rent => __('enums.inquiry_types.rent'),
            self::Other => __('enums.inquiry_types.other'),
        };
    }
}
