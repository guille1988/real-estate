<?php

declare(strict_types=1);

use App\Actions\DestroyImagesOfProperty;
use App\Exceptions\PropertyImagesNotDeletedException;
use App\Models\Image;
use App\Models\Property;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

it('keeps the records of the photos of a property when their folder cannot be deleted from the disk', function (): void {
    $fake = Storage::fake('images');

    // A disk that refuses to delete a folder, as one does when the server cannot remove it.
    $diskThatKeepsFolders = new class($fake->getDriver(), $fake->getAdapter(), $fake->getConfig()) extends FilesystemAdapter
    {
        public function deleteDirectory($directory): bool
        {
            return false;
        }
    };

    Storage::set('images', $diskThatKeepsFolders);

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create();

    $destroyImages = function () use ($property): void {
        app(DestroyImagesOfProperty::class)->execute($property);
    };

    expect($destroyImages)
        ->toThrow(PropertyImagesNotDeletedException::class)
        ->and($property->images()->count())->toBe(1);
});
