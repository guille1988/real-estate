<?php

declare(strict_types=1);

use App\Enums\AppearanceEnum;
use App\Enums\LocaleEnum;
use App\Models\Amenity;
use App\Models\ContactMessage;
use App\Models\Image;
use App\Models\Inquiry;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\PropertyMessage;
use App\Models\Subscriber;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('opens the public pages without javascript errors or console messages', function (LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
    /*
     * A page the server of SSR cannot draw shows the page of the error instead, which has neither a JavaScript error
     * nor a console message, so each page also shows that the server drew it.
     */
    $drawnByTheServer = '#app[data-server-rendered]';

    if ($systemAppearance === AppearanceEnum::Dark) {
        pest()
            ->browser()
            ->inDarkMode();
    }

    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    visit([
        route('home'),
        route('about'),
        route('services'),
        route('contact.index'),
        route('properties.index'),
        route('properties.show', $property->uuid),
        route('admin.login.create'),
    ])
        ->withLocale($locale->value)
        ->assertPresent($drawnByTheServer)
        ->assertNoSmoke();
})->with('languages')->with('systemAppearances');

it('opens the pages of the panel without javascript errors or console messages', function (LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
    /*
     * A page the server of SSR cannot draw shows the page of the error instead, which has neither a JavaScript error
     * nor a console message, so each page also shows that the server drew it.
     */
    $drawnByTheServer = '#app[data-server-rendered]';

    if ($systemAppearance === AppearanceEnum::Dark) {
        pest()
            ->browser()
            ->inDarkMode();
    }

    $administrator = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $amenity = $property->amenities()->sole();
    $pricingDetail = $property->pricingDetails()->sole();

    $contactMessage = ContactMessage::factory()
        ->create();

    $inquiry = Inquiry::factory()
        ->for($property)
        ->create();

    $propertyMessage = PropertyMessage::factory()
        ->create();

    Subscriber::factory()
        ->create();

    actingAs($administrator);

    visit([
        route('admin.dashboard'),
        route('admin.profile.edit'),
        route('admin.properties.index'),
        route('admin.properties.create'),
        route('admin.properties.show', $property->uuid),
        route('admin.properties.edit', $property->uuid),
        route('admin.images.index'),
        route('admin.images.create'),
        route('admin.amenities.index'),
        route('admin.amenities.create'),
        route('admin.amenities.show', $amenity->uuid),
        route('admin.amenities.edit', $amenity->uuid),
        route('admin.pricing-details.index'),
        route('admin.pricing-details.create'),
        route('admin.pricing-details.show', $pricingDetail->uuid),
        route('admin.pricing-details.edit', $pricingDetail->uuid),
        route('admin.contact-messages.index'),
        route('admin.contact-messages.show', $contactMessage->uuid),
        route('admin.inquiries.index'),
        route('admin.inquiries.show', $inquiry->uuid),
        route('admin.property-messages.index'),
        route('admin.property-messages.show', $propertyMessage->uuid),
        route('admin.subscribers.index'),
    ])
        ->withLocale($locale->value)
        ->assertPresent($drawnByTheServer)
        ->assertNoSmoke();
})->with('languages')->with('systemAppearances');
