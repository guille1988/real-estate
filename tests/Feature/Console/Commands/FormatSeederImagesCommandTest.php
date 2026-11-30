<?php

declare(strict_types=1);

use App\Console\Commands\FormatSeederImagesCommand;
use App\Enums\ImageFormatEnum;
use App\Enums\ImageQualityEnum;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

use function Pest\Laravel\artisan;

/*
 * Each test builds the folders of the seeders inside a storage of its own, so the photos the
 * application seeds with are never touched.
 */

it('turns a photo of a property dropped as it comes into a folder of its own name with every quality', function (): void {
    $storage = storage_path('framework/testing/seeders');
    File::deleteDirectory($storage);
    app()->useStoragePath($storage);

    $propertyFolder = storage_path(collect(FormatSeederImagesCommand::PROPERTY_PHOTOS)->first().'/houses/lake');
    File::ensureDirectoryExists($propertyFolder);
    $photo = UploadedFile::fake()->image('photo.png', 2400, 1200);
    File::copy($photo->path(), "$propertyFolder/1.png");

    artisan('format:seeder-images')
        ->expectsOutputToContain('1 image formatted successfully.')
        ->assertSuccessful();

    collect(ImageQualityEnum::cases())
        ->each(function (ImageQualityEnum $quality) use ($propertyFolder): void {
            $fileName = $quality->getFileName($quality->getFormat());

            expect(File::exists("$propertyFolder/1/$fileName"))->toBeTrue();
        });

    expect(File::exists("$propertyFolder/1.png"))->toBeFalse();
});

it('stores again in the format of its quality a version left in an older one, keeping its name', function (): void {
    $storage = storage_path('framework/testing/seeders');
    File::deleteDirectory($storage);
    app()->useStoragePath($storage);

    $quality = ImageQualityEnum::High;
    $olderFormat = ImageFormatEnum::Png;
    $photoFolder = storage_path(collect(FormatSeederImagesCommand::PROPERTY_PHOTOS)->first().'/houses/lake/1');
    File::ensureDirectoryExists($photoFolder);
    $photo = UploadedFile::fake()->image('photo.png');
    File::copy($photo->path(), "$photoFolder/{$quality->getFileName($olderFormat)}");

    artisan('format:seeder-images')
        ->assertSuccessful();

    expect(File::files($photoFolder))->toHaveCount(1)
        ->and(File::exists("$photoFolder/{$quality->getFileName($quality->getFormat())}"))->toBeTrue();
});

it('stores a thumbnail of the team and the testimonials in the low quality, keeping its name', function (string $folder): void {
    $storage = storage_path('framework/testing/seeders');
    File::deleteDirectory($storage);
    app()->useStoragePath($storage);

    $seederFolder = storage_path($folder);
    File::ensureDirectoryExists($seederFolder);
    $photo = UploadedFile::fake()->image('photo.png');
    File::copy($photo->path(), "$seederFolder/someone.png");

    artisan('format:seeder-images')
        ->assertSuccessful();

    $extension = ImageQualityEnum::Low->getFormat()->getExtension();

    expect(File::files($seederFolder))->toHaveCount(1)
        ->and(File::exists("$seederFolder/someone$extension"))->toBeTrue();
})->with(FormatSeederImagesCommand::THUMBNAILS);

it('leaves alone a file that is not a photo, and has nothing to format when every photo is converted', function (): void {
    $storage = storage_path('framework/testing/seeders');
    File::deleteDirectory($storage);
    app()->useStoragePath($storage);

    $propertyFolder = storage_path(collect(FormatSeederImagesCommand::PROPERTY_PHOTOS)->first().'/houses/lake');
    File::ensureDirectoryExists($propertyFolder);
    File::put("$propertyFolder/notes.txt", 'Not a photo.');
    $photo = UploadedFile::fake()->image('photo.png');
    File::copy($photo->path(), "$propertyFolder/1.png");

    artisan('format:seeder-images')
        ->assertSuccessful();

    artisan('format:seeder-images')
        ->expectsOutputToContain('There are no images to format.')
        ->assertSuccessful();

    expect(File::get("$propertyFolder/notes.txt"))->toBe('Not a photo.');
});
