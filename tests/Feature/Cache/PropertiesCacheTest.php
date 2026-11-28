<?php

declare(strict_types=1);

use App\Enums\PricingDetailCategoryEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyTypeEnum;
use App\Models\Amenity;
use App\Models\Faq;
use App\Models\Image;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\User;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * What the public site keeps in the cache about the properties, seen through its pages: each
 * test fills the cache with a visit, changes something from the panel and visits again.
 */

/**
 * A property the public site shows: it has its default image, an amenity and a pricing detail.
 *
 * @param  array<string, mixed>  $attributes
 */
function visibleProperty(array $attributes = []): Property
{
    $property = Property::factory()
        ->featured()
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork, ...$attributes]);

    Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    Amenity::factory()
        ->create(['property_id' => $property->id]);

    PricingDetail::factory()
        ->create(['property_id' => $property->id, 'category' => PricingDetailCategoryEnum::MonthlyCosts]);

    return $property;
}

// The same property with another title, sent from the panel as the frontend sends it.
function renameFromThePanel(Property $property, string $title, int $bedrooms = 2): void
{
    $administrator = User::factory()
        ->admin()
        ->create();

    test()->actingAs($administrator)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->only(['caption', 'address', 'description', 'bathrooms', 'area', 'price', 'is_featured']),
            'title' => $title,
            'bedrooms' => $bedrooms,
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    auth()->logout();
}

it('shows the new title of a property in the listing of the home after the panel changes it.', function (): void {
    $property = visibleProperty(['title' => 'Old title']);

    $this->get(route('home'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('properties.data.0.title', 'Old title'));

    renameFromThePanel($property, 'New title');

    $this->get(route('home'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('properties.data.0.title', 'New title'));
});

it('shows the new title of a property in the listing of properties, with and without filters, after the panel changes it.', function (array $filters): void {
    $property = visibleProperty(['title' => 'Old title']);

    $this->get(route('properties.index', $filters))
        ->assertInertia(fn (Assert $page): Assert => $page->where('properties.data.0.title', 'Old title'));

    renameFromThePanel($property, 'New title');

    $this->get(route('properties.index', $filters))
        ->assertInertia(fn (Assert $page): Assert => $page->where('properties.data.0.title', 'New title'));
})->with([
    'no filter' => [[]],
    'a location' => [['location' => 'newYork']],
    'a type and featured' => [['type' => 'house', 'isFeatured' => 1]],
]);

it('shows the new title of a property in its own page after the panel changes it.', function (): void {
    $property = visibleProperty(['title' => 'Old title']);

    $this->get(route('properties.show', $property->uuid))
        ->assertInertia(fn (Assert $page): Assert => $page->where('property.title', 'Old title'));

    renameFromThePanel($property, 'New title');

    $this->get(route('properties.show', $property->uuid))
        ->assertInertia(fn (Assert $page): Assert => $page->where('property.title', 'New title'));
});

it('stops showing a property once the panel deletes the last of its amenities.', function (): void {
    $property = visibleProperty();

    $this->get(route('properties.show', $property->uuid))
        ->assertOk();

    $this->actingAs(User::factory()->admin()->create())
        ->delete(route('admin.amenities.destroy', $property->amenities()->sole()->uuid))
        ->assertRedirect();

    auth()->logout();

    $this->get(route('properties.show', $property->uuid))
        ->assertForbidden();
});

it('offers more rooms to filter by after the panel gives a property more bedrooms.', function (): void {
    $property = visibleProperty(['bedrooms' => 2]);

    $this->get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('bedrooms', 2));

    renameFromThePanel($property, $property->title, bedrooms: 4);

    $this->get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('bedrooms', 4));
});

it('lists a new property in the selects of the panel right after it is created.', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    visibleProperty();

    $this->actingAs($administrator)
        ->get(route('admin.amenities.create'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties', 1));

    $data = Property::factory()
        ->make(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork])
        ->toArray();

    $this->actingAs($administrator)
        ->post(route('admin.properties.store'), [
            ...$data,
            'type' => PropertyTypeEnum::House->toFrontend(),
            'location' => PropertyLocationEnum::NewYork->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    $this->actingAs($administrator)
        ->get(route('admin.amenities.create'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties', 2));
});

it('keeps what does not depend on the properties when the panel changes one.', function (): void {
    $property = visibleProperty();

    Faq::factory()
        ->create();

    $this->get(route('home'))
        ->assertOk();

    expect(cache()->has('faq'))->toBeTrue()
        ->and(cache()->has('home_assets'))->toBeTrue()
        ->and(propertiesCache()->has('featured_properties'))->toBeTrue();

    renameFromThePanel($property, 'New title');

    expect(cache()->has('faq'))->toBeTrue()
        ->and(cache()->has('home_assets'))->toBeTrue()
        ->and(propertiesCache()->has('featured_properties'))->toBeFalse();
});

it('keeps refusing the attempts of a login after the panel changes a property.', function (): void {
    $this->freezeTime();

    $property = visibleProperty();

    collect(range(1, 5))
        ->each(fn (): TestResponse => $this->post(route('admin.login.store'), ['email' => 'intruder@example.com', 'password' => 'a-wrong-password']));

    renameFromThePanel($property, 'New title');

    $this->from(route('admin.login.create'))
        ->post(route('admin.login.store'), ['email' => 'intruder@example.com', 'password' => 'a-wrong-password'])
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 60 seconds.']);
});
