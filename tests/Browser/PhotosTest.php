<?php

declare(strict_types=1);

use App\Models\Amenity;
use App\Models\Image;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\User;

use function Pest\Laravel\actingAs;

/*
 * The photos of the page that did not load. A photo that waits to be scrolled into view is asked
 * for at once, and the script waits until every photo has either loaded or failed.
 */
const PHOTOS_THAT_DID_NOT_LOAD = <<<'JS'
    (async () => {
        const photos = Array.from(document.images);

        photos.forEach((photo) => {
            photo.loading = 'eager';
        });

        await Promise.all(photos.map((photo) => photo.complete
            ? Promise.resolve()
            : new Promise((resolve) => {
                photo.addEventListener('load', resolve, { once: true });
                photo.addEventListener('error', resolve, { once: true });
            })));

        return photos
            .filter((photo) => photo.naturalWidth === 0)
            .map((photo) => photo.getAttribute('src'));
    })()
    JS;

it('shows every photo of the public pages', function (string $route): void {
    Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    Team::factory()
        ->create(['thumbnail' => 'thumbnails/david_brown.jpg']);

    Testimonial::factory()
        ->create(['thumbnail' => 'thumbnails/devon_ackley.jpg']);

    $page = visit(route($route));

    expect($page->script(PHOTOS_THAT_DID_NOT_LOAD))->toBe([]);
})->with(['home', 'about', 'services', 'contact.index', 'properties.index']);

it('shows every photo of the gallery of a property', function (): void {
    $property = Property::factory()
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    Image::factory()
        ->for($property)
        ->default()
        ->create(['path' => 'three_pigs_house.jpeg']);

    Image::factory()
        ->for($property)
        ->create(['path' => 'property_image_wildcard.jpeg']);

    $page = visit(route('properties.show', $property->uuid));

    expect($page->script(PHOTOS_THAT_DID_NOT_LOAD))->toBe([]);
});

it('shows every photo of the pages of the panel', function (string $route): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    Property::factory()
        ->has(Image::factory()->default())
        ->create();

    actingAs($administrator);

    $page = visit(route($route));

    expect($page->script(PHOTOS_THAT_DID_NOT_LOAD))->toBe([]);
})->with(['admin.dashboard', 'admin.profile.edit', 'admin.properties.index', 'admin.images.index']);
