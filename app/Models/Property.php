<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\PropertyBuilder;
use App\Collections\PricingDetailCollection;
use App\Enums\ImageQualityEnum;
use App\Enums\LocaleEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyTypeEnum;
use App\Policies\PropertyPolicy;
use Carbon\CarbonImmutable;
use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\UseEloquentBuilder;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;

/**
 * @property-read int $id
 * @property-read string $uuid
 * @property-read string $caption
 * @property-read string $title
 * @property-read string $description
 * @property-read string $address
 * @property-read PropertyTypeEnum $type
 * @property-read PropertyLocationEnum $location
 * @property-read int $bathrooms
 * @property-read int $bedrooms
 * @property-read int $area
 * @property-read int $price
 * @property-read bool $is_featured
 * @property-read CarbonImmutable|null $created_at
 * @property-read CarbonImmutable|null $updated_at
 * @property-read Image|null $defaultImage
 * @property-read Collection<int, Amenity> $amenities
 * @property-read Collection<int, Image> $images
 * @property-read Collection<int, Inquiry> $inquiries
 * @property-read PricingDetailCollection $pricingDetails
 */
#[Table('properties')]
#[Unguarded]
#[Hidden('id')]
#[RouteKey('uuid')]
#[UseEloquentBuilder(PropertyBuilder::class)]
#[UseFactory(PropertyFactory::class)]
#[UsePolicy(PropertyPolicy::class)]
final class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array // @pest-arch-ignore-line
    {
        return [
            'id' => 'integer',
            'uuid' => 'string',
            'caption' => 'string',
            'title' => 'string',
            'description' => 'string',
            'address' => 'string',
            'type' => PropertyTypeEnum::class,
            'location' => PropertyLocationEnum::class,
            'bathrooms' => 'integer',
            'bedrooms' => 'integer',
            'area' => 'integer',
            'price' => 'integer',
            'is_featured' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getDollarPrice(): string
    {
        /**
         * Dollars are written the American way in every language.
         *
         * @var string
         */
        return Number::currency(
            number: $this->price,
            in: 'USD',
            locale: LocaleEnum::English->value,
            precision: 0,
        );
    }

    public function getBathroomWithLeftPad(): string
    {
        return str((string) $this->bathrooms)
            ->padLeft(2, '0')
            ->toString();
    }

    public function getBedroomWithLeftPad(): string
    {
        return str((string) $this->bedrooms)
            ->padLeft(2, '0')
            ->toString();
    }

    public function getAreaOnSquareFeet(): string
    {
        /**
         * @var string $area
         */
        $area = Number::format($this->area);

        return __('enums.area', ['area' => $area]);
    }

    public function getFullAddress(): string
    {
        return str($this->address)
            ->append(', ', $this->location->title())
            ->toString();
    }

    // Search engines cut a description longer than 160 characters.
    public function getShortDescription(): string
    {
        return str($this->description)
            ->squish()
            ->limit(160)
            ->toString();
    }

    // The folder of the property holds one folder per photo, named after the uuid of the photo.
    public function getFolderPath(): string
    {
        return $this->uuid;
    }

    public function deleteFolderIfEmpty(): void
    {
        $remainingFiles = Storage::disk('images')
            ->allFiles($this->getFolderPath());

        if (count($remainingFiles) === 0) {
            Storage::disk('images')
                ->deleteDirectory($this->getFolderPath());
        }
    }

    // A property without a default photo has no url: the frontend draws in its place a box that says so.
    public function getDefaultImageUrl(ImageQualityEnum $quality): ?string
    {
        return $this->defaultImage?->getUrl($quality);
    }

    // A property is shown only with its images, its amenities and its pricing details.
    public function canShowProperty(bool $loadCount = false): bool
    {
        $countsByRelation = [
            'amenities' => 'amenities_count',
            'images' => 'images_count',
            'pricingDetails' => 'pricing_details_count',
        ];

        if ($loadCount) {
            $this->loadCount(array_keys($countsByRelation));
        }

        return array_all($countsByRelation, fn (string $field): bool => isset($this->$field) && $this->$field !== 0);
    }

    public function setAllImagesAsNonDefault(): void
    {
        $this->images()->update(['is_default' => false]);
    }

    /**
     * @return HasOne<Image, $this>
     */
    public function defaultImage(): HasOne
    {
        return $this->hasOne(Image::class)
            ->whereDefault()
            ->chaperone();
    }

    /**
     * @return HasMany<Amenity, $this>
     */
    public function amenities(): HasMany
    {
        return $this->hasMany(Amenity::class);
    }

    /**
     * @return HasMany<Image, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(Image::class)
            ->orderByDesc('is_default')
            ->chaperone();
    }

    /**
     * @return HasMany<Inquiry, $this>
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * @return HasMany<PricingDetail, $this>
     */
    public function pricingDetails(): HasMany
    {
        return $this->hasMany(PricingDetail::class);
    }
}
