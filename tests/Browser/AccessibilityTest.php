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

it('shows the public pages without accessibility issues', function (string $route, LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
    if ($systemAppearance === AppearanceEnum::Dark) {
        pest()
            ->browser()
            ->inDarkMode();
    }

    Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    visit(route($route))
        ->withLocale($locale->value)
        ->assertNoAccessibilityIssues();
})->with(['home', 'about', 'services', 'contact.index', 'properties.index', 'admin.login.create'])
    ->with('languages')
    ->with('systemAppearances');

it('shows the page of a property without accessibility issues', function (LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
    if ($systemAppearance === AppearanceEnum::Dark) {
        pest()
            ->browser()
            ->inDarkMode();
    }

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    visit(route('properties.show', $property->uuid))
        ->withLocale($locale->value)
        ->assertNoAccessibilityIssues();
})->with('languages')->with('systemAppearances');

it('shows the lists and forms of the panel without accessibility issues', function (string $route, LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
    if ($systemAppearance === AppearanceEnum::Dark) {
        pest()
            ->browser()
            ->inDarkMode();
    }

    $administrator = User::factory()
        ->admin()
        ->create();

    Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    ContactMessage::factory()
        ->create();

    PropertyMessage::factory()
        ->create();

    Subscriber::factory()
        ->create();

    actingAs($administrator);

    visit(route($route))
        ->withLocale($locale->value)
        ->assertNoAccessibilityIssues();
})->with([
    'admin.dashboard',
    'admin.profile.edit',
    'admin.properties.index',
    'admin.properties.create',
    'admin.images.index',
    'admin.images.create',
    'admin.amenities.index',
    'admin.amenities.create',
    'admin.pricing-details.index',
    'admin.pricing-details.create',
    'admin.contact-messages.index',
    'admin.inquiries.index',
    'admin.property-messages.index',
    'admin.subscribers.index',
])
    ->with('languages')
    ->with('systemAppearances');

it('shows the records of the panel without accessibility issues', function (string $resource, LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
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

    $inquiry = Inquiry::factory()
        ->for($property)
        ->createOne();

    $records = [
        'admin.properties.show' => $property->uuid,
        'admin.properties.edit' => $property->uuid,
        'admin.amenities.show' => $property->amenities()->sole()->uuid,
        'admin.amenities.edit' => $property->amenities()->sole()->uuid,
        'admin.pricing-details.show' => $property->pricingDetails()->sole()->uuid,
        'admin.pricing-details.edit' => $property->pricingDetails()->sole()->uuid,
        'admin.contact-messages.show' => ContactMessage::factory()->createOne()->uuid,
        'admin.inquiries.show' => $inquiry->uuid,
        'admin.property-messages.show' => PropertyMessage::factory()->createOne()->uuid,
    ];

    actingAs($administrator);

    visit(route($resource, collect($records)->get($resource)))
        ->withLocale($locale->value)
        ->assertNoAccessibilityIssues();
})->with([
    'admin.properties.show',
    'admin.properties.edit',
    'admin.amenities.show',
    'admin.amenities.edit',
    'admin.pricing-details.show',
    'admin.pricing-details.edit',
    'admin.contact-messages.show',
    'admin.inquiries.show',
    'admin.property-messages.show',
])
    ->with('languages')
    ->with('systemAppearances');
