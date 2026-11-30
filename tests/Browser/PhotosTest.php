<?php

declare(strict_types=1);

use App\Enums\ImageQualityEnum;
use App\Models\Amenity;
use App\Models\Image;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\PropertySeeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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

/*
 * The server of the tests serves the real public disks, so every photo a test creates gets the files
 * of the photo the seeders fill properties with, and the folder of its property is deleted at the end.
 */

it('shows every photo of the public pages', function (string $route): void {
    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $property->images->each(function (Image $image): void {
        File::copyDirectory(storage_path(PropertySeeder::FILLER_PHOTO), Storage::disk('images')->path($image->getFolderPath()));
    });

    $thumbnailExtension = ImageQualityEnum::Low->getFormat()->getExtension();

    Team::factory()
        ->create(['thumbnail' => "david_brown$thumbnailExtension"]);

    Testimonial::factory()
        ->create(['thumbnail' => "devon_ackley$thumbnailExtension"]);

    $page = visit(route($route));

    $photosThatDidNotLoad = $page->script(PHOTOS_THAT_DID_NOT_LOAD);

    Storage::disk('images')->deleteDirectory($property->getFolderPath());

    expect($photosThatDidNotLoad)->toBe([]);
})->with(['home', 'about', 'services', 'contact.index', 'properties.index']);

it('shows every photo of the gallery of a property, small and large', function (): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Image::factory()->notDefault())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $property->images->each(function (Image $image): void {
        File::copyDirectory(storage_path(PropertySeeder::FILLER_PHOTO), Storage::disk('images')->path($image->getFolderPath()));
    });

    $page = visit(route('properties.show', $property->uuid));

    $photosThatDidNotLoad = $page->script(PHOTOS_THAT_DID_NOT_LOAD);

    Storage::disk('images')->deleteDirectory($property->getFolderPath());

    expect($photosThatDidNotLoad)->toBe([]);
});

it('shows every photo of the pages of the panel', function (string $route): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create();

    $property->images->each(function (Image $image): void {
        File::copyDirectory(storage_path(PropertySeeder::FILLER_PHOTO), Storage::disk('images')->path($image->getFolderPath()));
    });

    actingAs($administrator);

    $page = visit(route($route));

    $photosThatDidNotLoad = $page->script(PHOTOS_THAT_DID_NOT_LOAD);

    Storage::disk('images')->deleteDirectory($property->getFolderPath());

    expect($photosThatDidNotLoad)->toBe([]);
})->with(['admin.dashboard', 'admin.profile.edit', 'admin.properties.index', 'admin.images.index']);
