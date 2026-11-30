<?php

declare(strict_types=1);

namespace App\Extensions\Head\Heads;

use App\Enums\ImageQualityEnum;
use App\Extensions\Head\Contracts\PageHeadContract;
use App\Models\Property;
use Laravel\Head\HeadManager;

final class PropertyHead implements PageHeadContract
{
    // Search engines cut a description longer than this.
    public const int DESCRIPTION_LENGTH = 160;

    public function __invoke(HeadManager $head, Property $property): void
    {
        $description = str($property->description)
            ->squish()
            ->limit(self::DESCRIPTION_LENGTH)
            ->toString();

        $head->title($property->title)
            ->description($description)
            ->ogImage($property->getDefaultImageUrl(ImageQualityEnum::High), alt: $property->title);
    }
}
