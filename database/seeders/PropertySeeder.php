<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PropertyTypeEnum;
use App\Exceptions\NotFoundPropertyTypeException;
use App\Models\Image;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\LazyCollection;
use Random\RandomException;
use Throwable;

/*
 * The photos of the seeders are kept already converted (see format:seeder-images): a photo is a folder
 * with one file per quality, so seeding a photo is copying its folder into the folder of the photo.
 */
final class PropertySeeder extends Seeder
{
    public const string FILLER_PHOTO = 'app/private/seeders/filler/three_pigs_house';

    private const string PROPERTY_PHOTOS = 'app/private/seeders/images';

    /**
     * @throws RandomException
     */
    public function seedFillingFactories(int $count = 10): void
    {
        Property::factory($count)
            ->create()
            ->lazy()
            ->chunk(100)
            ->each(function (LazyCollection $properties): void {
                $properties->each(function (Property $property): void {
                    $defaultImage = Image::factory()
                        ->default()
                        ->make(['property_id' => $property->id]);

                    $images = Image::factory(fake()->numberBetween(1, 30))
                        ->notDefault()
                        ->make(['property_id' => $property->id])
                        ->prepend($defaultImage);

                    $images->each(function (Image $image) use ($property): void {
                        $this->copyPhoto(storage_path(self::FILLER_PHOTO), $property, $image);
                    });

                    /**
                     * @var array<int, array<string, mixed>> $rows
                     */
                    $rows = $images->map->getAttributes()
                        ->all();

                    Image::query()
                        ->fillAndInsert($rows);
                });
            });
    }

    /**
     * @throws Throwable
     */
    public function run(): void
    {
        // Made-up records to develop with: production has nothing to seed here.
        if (app()->isProduction()) {
            return;
        }

        $this->deleteCurrentImages();
        $this->seedImages();
        $this->seedFillingFactories();
    }

    private function deleteCurrentImages(): void
    {
        File::deleteDirectory(Storage::disk('images')->path(''));
    }

    /**
     * @throws Throwable
     */
    private function seedImages(): void
    {
        LazyCollection::make(File::directories(storage_path(self::PROPERTY_PHOTOS)))
            ->each(function (mixed $propertyTypeDirectory): void {
                /**
                 * @var string $propertyTypeDirectory
                 */
                LazyCollection::make(File::directories($propertyTypeDirectory))
                    ->each(function (mixed $propertyDirectory) use ($propertyTypeDirectory): void {
                        $property = Property::factory()
                            ->featured()
                            ->create(['type' => $this->getPropertyType($propertyTypeDirectory)]);

                        /**
                         * @var string $propertyDirectory
                         */
                        LazyCollection::make(File::directories($propertyDirectory))
                            ->each(function (mixed $photoDirectory) use ($property): void {
                                /**
                                 * @var string $photoDirectory
                                 */
                                $this->createImage($photoDirectory, $property);
                            });
                    });
            });
    }

    /**
     * @throws Throwable
     */
    private function getPropertyType(string $propertyTypeDirectory): PropertyTypeEnum
    {
        $rawPropertyType = str($propertyTypeDirectory)
            ->afterLast('/')
            ->singular()
            ->toString();

        $propertyType = PropertyTypeEnum::tryFrom($rawPropertyType);
        throw_if(is_null($propertyType), NotFoundPropertyTypeException::class);

        return $propertyType;
    }

    private function createImage(string $photoDirectory, Property $property): void
    {
        $isDefault = str($photoDirectory)
            ->afterLast('/')
            ->contains('default');

        $image = Image::factory()
            ->for($property)
            ->create(['is_default' => $isDefault]);

        $this->copyPhoto($photoDirectory, $property, $image);
    }

    private function copyPhoto(string $photoDirectory, Property $property, Image $image): void
    {
        $destination = str($property->getFolderPath())
            ->append('/', $image->uuid)
            ->toString();

        File::copyDirectory($photoDirectory, Storage::disk('images')->path($destination));
    }
}
