<?php

declare(strict_types=1);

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

it('shows the public pages without accessibility issues', function (string $route): void {
    Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    visit(route($route))->assertNoAccessibilityIssues();
})->with(['home', 'about', 'services', 'contact.index', 'properties.index', 'admin.login.create']);

it('shows the page of a property without accessibility issues', function (): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    visit(route('properties.show', $property->uuid))->assertNoAccessibilityIssues();
});

it('shows the lists and forms of the panel without accessibility issues', function (string $route): void {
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

    visit(route($route))->assertNoAccessibilityIssues();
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
]);

it('shows the records of the panel without accessibility issues', function (string $resource): void {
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

    visit(route($resource, collect($records)->get($resource)))->assertNoAccessibilityIssues();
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
]);
