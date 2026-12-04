<?php

declare(strict_types=1);

use App\Enums\ImageQualityEnum;
use App\Models\Property;

it('has no url for its photo while it has no default one, so the frontend draws the box that says so', function (ImageQualityEnum $quality): void {
    $property = Property::factory()->create();

    expect($property->getDefaultImageUrl($quality))->toBeNull();
})->with(ImageQualityEnum::cases());

it('describes a property in the 160 characters search engines show, with its spaces squeezed', function (): void {
    $description = str("A long\n  description. ")
        ->repeat(30)
        ->toString();

    $property = Property::factory()->make(['description' => $description]);

    $squeezed = str('A long description. ')
        ->repeat(30)
        ->trim();

    $cut = $squeezed
        ->substr(0, 160)
        ->rtrim()
        ->append('...')
        ->toString();

    expect($property->getShortDescription())->toBe($cut);
});

it('keeps a short description whole, with its spaces squeezed', function (): void {
    $property = Property::factory()->make(['description' => "A small\n  house  by the lake."]);

    expect($property->getShortDescription())->toBe('A small house by the lake.');
});
