<?php

declare(strict_types=1);

use App\Exceptions\ImageNotDeletedException;
use App\Models\Image;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

it('keeps the record of a photo whose folder cannot be deleted from the disk', function (): void {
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

    $image = Image::factory()
        ->create();

    $deleteCompletely = function () use ($image): void {
        $image->deleteCompletely();
    };

    $imageExists = Image::query()
        ->whereKey($image->id)
        ->exists();

    expect($deleteCompletely)->toThrow(ImageNotDeletedException::class)
        ->and($imageExists)->toBeTrue();
});
