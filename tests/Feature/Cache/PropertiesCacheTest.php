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

use function Pest\Laravel\actingAs;
use function Pest\Laravel\freezeTime;
use function Pest\Laravel\from;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('shows the new title of a property in the listing of the home after the panel changes it', function (): void {
    // A property the public site shows: it has its default image, an amenity and a pricing detail.
    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork, 'title' => 'Old title']);

    get(route('home'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('properties.data.0.title', 'Old title'));

    $administrator = User::factory()
        ->admin()
        ->create();

    // The same property with another title, sent from the panel as the frontend sends it.
    actingAs($administrator)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->only(['caption', 'address', 'description', 'bathrooms', 'area', 'price', 'is_featured']),
            'title' => 'New title',
            'bedrooms' => 2,
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    auth()->logout();

    get(route('home'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('properties.data.0.title', 'New title'));
});

it('shows the new title of a property in the listing of properties, with and without filters, after the panel changes it', function (array $filters): void {
    // A property the public site shows: it has its default image, an amenity and a pricing detail.
    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork, 'title' => 'Old title']);

    get(route('properties.index', $filters))
        ->assertInertia(fn (Assert $page): Assert => $page->where('properties.data.0.title', 'Old title'));

    $administrator = User::factory()
        ->admin()
        ->create();

    // The same property with another title, sent from the panel as the frontend sends it.
    actingAs($administrator)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->only(['caption', 'address', 'description', 'bathrooms', 'area', 'price', 'is_featured']),
            'title' => 'New title',
            'bedrooms' => 2,
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    auth()->logout();

    get(route('properties.index', $filters))
        ->assertInertia(fn (Assert $page): Assert => $page->where('properties.data.0.title', 'New title'));
})->with([
    'no filter' => [[]],
    'a location' => [['location' => 'newYork']],
    'a type and featured' => [['type' => 'house', 'isFeatured' => 1]],
]);

it('shows the new title of a property in its own page after the panel changes it', function (): void {
    // A property the public site shows: it has its default image, an amenity and a pricing detail.
    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork, 'title' => 'Old title']);

    get(route('properties.show', $property->uuid))
        ->assertInertia(fn (Assert $page): Assert => $page->where('property.title', 'Old title'));

    $administrator = User::factory()
        ->admin()
        ->create();

    // The same property with another title, sent from the panel as the frontend sends it.
    actingAs($administrator)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->only(['caption', 'address', 'description', 'bathrooms', 'area', 'price', 'is_featured']),
            'title' => 'New title',
            'bedrooms' => 2,
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    auth()->logout();

    get(route('properties.show', $property->uuid))
        ->assertInertia(fn (Assert $page): Assert => $page->where('property.title', 'New title'));
});

it('stops showing a property once the panel deletes the last of its amenities', function (): void {
    // A property the public site shows: it has its default image, an amenity and a pricing detail.
    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork]);

    get(route('properties.show', $property->uuid))
        ->assertOk();

    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->delete(route('admin.amenities.destroy', $property->amenities()->sole()->uuid))
        ->assertRedirect();

    auth()->logout();

    get(route('properties.show', $property->uuid))
        ->assertForbidden();
});

it('offers more rooms to filter by after the panel gives a property more bedrooms', function (): void {
    // A property the public site shows: it has its default image, an amenity and a pricing detail.
    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork, 'bedrooms' => 2]);

    get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('bedrooms', 2));

    $administrator = User::factory()
        ->admin()
        ->create();

    // The same property with another title, sent from the panel as the frontend sends it.
    actingAs($administrator)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->only(['caption', 'address', 'description', 'bathrooms', 'area', 'price', 'is_featured']),
            'title' => $property->title,
            'bedrooms' => 4,
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    auth()->logout();

    get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('bedrooms', 4));
});

it('lists a new property in the selects of the panel right after it is created', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    // A property the public site shows: it has its default image, an amenity and a pricing detail.
    Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork]);

    actingAs($administrator)
        ->get(route('admin.amenities.create'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties', 1));

    $data = Property::factory()
        ->make(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork])
        ->toArray();

    actingAs($administrator)
        ->post(route('admin.properties.store'), [
            ...$data,
            'type' => PropertyTypeEnum::House->toFrontend(),
            'location' => PropertyLocationEnum::NewYork->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    actingAs($administrator)
        ->get(route('admin.amenities.create'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties', 2));
});

it('keeps what does not depend on the properties when the panel changes one', function (): void {
    // A property the public site shows: it has its default image, an amenity and a pricing detail.
    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork]);

    Faq::factory()
        ->create();

    get(route('home'))
        ->assertOk();

    expect(cache()->has('faq'))->toBeTrue()
        ->and(cache()->has('home_assets'))->toBeTrue()
        ->and(propertiesCache()->has('featured_properties'))->toBeTrue();

    $administrator = User::factory()
        ->admin()
        ->create();

    // The same property with another title, sent from the panel as the frontend sends it.
    actingAs($administrator)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->only(['caption', 'address', 'description', 'bathrooms', 'area', 'price', 'is_featured']),
            'title' => 'New title',
            'bedrooms' => 2,
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    auth()->logout();

    expect(cache()->has('faq'))->toBeTrue()
        ->and(cache()->has('home_assets'))->toBeTrue()
        ->and(propertiesCache()->has('featured_properties'))->toBeFalse();
});

it('keeps refusing the attempts of a login after the panel changes a property', function (): void {
    freezeTime();

    // A property the public site shows: it has its default image, an amenity and a pricing detail.
    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork]);

    collect(range(1, 5))
        ->each(function (): TestResponse {
            return post(route('admin.login.store'), ['email' => 'intruder@example.com', 'password' => 'a-wrong-password']);
        });

    $administrator = User::factory()
        ->admin()
        ->create();

    // The same property with another title, sent from the panel as the frontend sends it.
    actingAs($administrator)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->only(['caption', 'address', 'description', 'bathrooms', 'area', 'price', 'is_featured']),
            'title' => 'New title',
            'bedrooms' => 2,
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    auth()->logout();

    from(route('admin.login.create'))
        ->post(route('admin.login.store'), ['email' => 'intruder@example.com', 'password' => 'a-wrong-password'])
        ->assertSessionHasErrors(['email' => 'Too many attempts. Please try again in 60 seconds.']);
});
