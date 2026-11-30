<?php

declare(strict_types=1);

use App\Enums\ImageQualityEnum;
use App\Models\Amenity;
use App\Models\Image;
use App\Models\Inquiry;
use App\Models\PricingDetail;
use App\Models\Property;

it('lets a visitor ask about a property from its page', function (): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    visit(route('properties.show', $property->uuid))
        ->type('#firstName', 'Ada')
        ->type('#lastName', 'Lovelace')
        ->type('#email', 'ada@example.com')
        ->type('#phone', '1234567890')
        ->type('#message', 'Can I visit it on Saturday?')
        ->check('#termsAgreed')
        ->press('Send Your Message')
        ->assertSee('Thank you for contacting us. We will get back to you as soon as possible.')
        ->assertNoJavaScriptErrors();

    $inquiry = Inquiry::query()->sole();

    expect($inquiry->email)->toBe('ada@example.com')
        ->and($inquiry->property_id)->toBe($property->id);
});

it('moves through the photos of a property with the arrows of its gallery', function (): void {
    $property = Property::factory()
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $first = Image::factory()
        ->for($property)
        ->default()
        ->create();

    $second = Image::factory()
        ->for($property)
        ->create();

    $mainPhoto = 'button[aria-label="View larger image"] img';

    visit(route('properties.show', $property->uuid))
        ->assertAttribute($mainPhoto, 'src', $first->getUrl(ImageQualityEnum::High))
        ->click('button[aria-label="Next image"]')
        ->assertAttribute($mainPhoto, 'src', $second->getUrl(ImageQualityEnum::High))
        ->click('button[aria-label="Previous image"]')
        ->assertAttribute($mainPhoto, 'src', $first->getUrl(ImageQualityEnum::High))
        ->assertNoJavaScriptErrors();
});
