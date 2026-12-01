<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum ContactMessageSourceEnum: string
{
    use TravelsToFrontend;

    case Search = 'search';
    case Social = 'social';
    case Referral = 'referral';
    case Other = 'other';

    public function title(): string
    {
        return match ($this) {
            self::Search => __('enums.sources.search'),
            self::Social => __('enums.sources.social'),
            self::Referral => __('enums.sources.referral'),
            self::Other => __('enums.sources.other'),
        };
    }
}
