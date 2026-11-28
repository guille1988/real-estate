<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum PricingDetailSortEnum: string
{
    use TravelsToFrontend;

    case Name = 'name';
    case Price = 'price';
    case Category = 'category';
}
