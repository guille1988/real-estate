<?php

declare(strict_types=1);

use App\Enums\AssetEnum;
use App\Enums\ImageQualityEnum;
use App\Models\Property;

it('shows the placeholder of a property while it has no default photo', function (ImageQualityEnum $quality): void {
    $property = Property::factory()->create();

    expect($property->getDefaultImageUrl($quality))
        ->toBe(AssetEnum::PropertyPlaceholder->getUrl());
})->with(ImageQualityEnum::cases());
