<?php

declare(strict_types=1);

namespace App\Extensions\Head\Heads;

use App\Extensions\Head\Contracts\PageHeadContract;
use App\Models\PricingDetail;
use Laravel\Head\HeadManager;

final class PricingDetailHead implements PageHeadContract
{
    public function __invoke(HeadManager $head, PricingDetail $pricingDetail): void
    {
        $head->title($pricingDetail->name);
    }
}
