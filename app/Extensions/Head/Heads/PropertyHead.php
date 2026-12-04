<?php

declare(strict_types=1);

namespace App\Extensions\Head\Heads;

use App\Enums\AssetEnum;
use App\Enums\ImageQualityEnum;
use App\Extensions\Head\Contracts\PageHeadContract;
use App\Models\Property;
use Laravel\Head\HeadManager;

final class PropertyHead implements PageHeadContract
{
    public function __invoke(HeadManager $head, Property $property): void
    {
        // A property without a default photo is shared with the image of the site.
        $image = $property->getDefaultImageUrl(ImageQualityEnum::High) ?? AssetEnum::Logo->getUrl();

        $head->title($property->title)
            ->description($property->getShortDescription())
            ->ogImage($image, alt: $property->title);
    }
}
