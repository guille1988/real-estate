<?php

declare(strict_types=1);

namespace App\Extensions\Head\Heads;

use App\Models\Property;
use Laravel\Head\HeadManager;

final class PropertyHead implements PageHeadContract
{
    // Search engines cut a description longer than this.
    public const int DESCRIPTION_LENGTH = 160;

    public function __invoke(HeadManager $head, Property $property): void
    {
        $head->title($property->title)
            ->description(str($property->description)->squish()->limit(self::DESCRIPTION_LENGTH)->toString())
            ->ogImage($property->getDefaultImage(), alt: $property->title);
    }
}
