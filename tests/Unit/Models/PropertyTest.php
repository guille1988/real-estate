<?php

declare(strict_types=1);

use App\Enums\ImageQualityEnum;
use App\Models\Property;

it('has no url for its photo while it has no default one, so the frontend draws the box that says so', function (ImageQualityEnum $quality): void {
    $property = Property::factory()->create();

    expect($property->getDefaultImageUrl($quality))->toBeNull();
})->with(ImageQualityEnum::cases());
