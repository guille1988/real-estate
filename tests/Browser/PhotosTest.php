<?php

declare(strict_types=1);

use App\Enums\SeederPhotoEnum;
use App\Models\Amenity;
use App\Models\Image;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

/*
 * The server of the tests serves the real public disks, so every photo a test creates gets the files
 * of the photo the seeders fill properties with, and the folder of its property is deleted at the end.
 */

it('shows every photo of the public pages', function (string $route): void {
    /*
     * The photos of the page that did not load. A photo that waits to be scrolled into view is asked
     * for at once, and the script waits until every photo has either loaded or failed.
     */
    $photosThatDidNotLoad = <<<'JS'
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

    $property = Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $property->images->each(function (Image $image): void {
        File::copyDirectory(SeederPhotoEnum::Filler->getPath(), Storage::disk('images')->path($image->getFolderPath()));
    });

    $page = visit(route($route));

    $photosThatDidNotLoad = $page->script($photosThatDidNotLoad);

    Storage::disk('images')->deleteDirectory($property->getFolderPath());

    expect($photosThatDidNotLoad)->toBe([]);
})->with(['home', 'about', 'services', 'contact.index', 'properties.index']);

it('shows every photo of the gallery of a property, small and large', function (): void {
    /*
     * The photos of the page that did not load. A photo that waits to be scrolled into view is asked
     * for at once, and the script waits until every photo has either loaded or failed.
     */
    $photosThatDidNotLoad = <<<'JS'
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

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Image::factory()->notDefault())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $property->images->each(function (Image $image): void {
        File::copyDirectory(SeederPhotoEnum::Filler->getPath(), Storage::disk('images')->path($image->getFolderPath()));
    });

    $page = visit(route('properties.show', $property->uuid));

    $photosThatDidNotLoad = $page->script($photosThatDidNotLoad);

    Storage::disk('images')->deleteDirectory($property->getFolderPath());

    expect($photosThatDidNotLoad)->toBe([]);
});

it('shows every photo of the pages of the panel', function (string $route): void {
    /*
     * The photos of the page that did not load. A photo that waits to be scrolled into view is asked
     * for at once, and the script waits until every photo has either loaded or failed.
     */
    $photosThatDidNotLoad = <<<'JS'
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

    $administrator = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create();

    $property->images->each(function (Image $image): void {
        File::copyDirectory(SeederPhotoEnum::Filler->getPath(), Storage::disk('images')->path($image->getFolderPath()));
    });

    actingAs($administrator);

    $page = visit(route($route));

    $photosThatDidNotLoad = $page->script($photosThatDidNotLoad);

    Storage::disk('images')->deleteDirectory($property->getFolderPath());

    expect($photosThatDidNotLoad)->toBe([]);
})->with(['admin.dashboard', 'admin.profile.edit', 'admin.properties.index', 'admin.images.index']);
