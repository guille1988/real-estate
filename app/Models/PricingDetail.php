<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\PricingDetailBuilder;
use App\Collections\PricingDetailCollection;
use App\Enums\PricingDetailCategoryEnum;
use App\Policies\PricingDetailPolicy;
use Carbon\CarbonImmutable;
use Database\Factories\PricingDetailFactory;
use Illuminate\Database\Eloquent\Attributes\CollectedBy;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\UseEloquentBuilder;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;

/**
 *  @property-read int $id
 *  @property-read string $uuid
 *  @property-read string $name
 *  @property-read null|string $description
 *  @property-read PricingDetailCategoryEnum $category
 *  @property-read int $price
 *  @property-read int $property_id
 *  @property-read CarbonImmutable|null $created_at
 *  @property-read CarbonImmutable|null $updated_at
 */
#[Table('pricing_details')]
#[Unguarded]
#[RouteKey('uuid')]
#[CollectedBy(PricingDetailCollection::class)]
#[UseEloquentBuilder(PricingDetailBuilder::class)]
#[UseFactory(PricingDetailFactory::class)]
#[UsePolicy(PricingDetailPolicy::class)]
final class PricingDetail extends Model
{
    /** @use HasFactory<PricingDetailFactory> */
    use HasFactory, HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array // @pest-arch-ignore-line
    {
        return [
            'category' => PricingDetailCategoryEnum::class,
        ];
    }

    /**
     * Get the fields from which will be unique.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /*
     * Formats the price to dollar.
     */
    public function getDollarPrice(): string
    {
        return $this->doesntHavePrice()
            ? $this->getSpecialPrice()
            : $this->getPrice();
    }

    /*
     * Determines if the pricing detail has a price.
     */
    public function doesntHavePrice(): bool
    {
        return $this->price === 0;
    }

    /*
     * Gets the price for special cases.
     */
    public function getSpecialPrice(): string
    {
        return $this->category->getSpecialPrice();
    }

    /*
     * Gets the formatted price.
     */
    public function getPrice(): string
    {
        /** @var string */
        return Number::currency(
            number: $this->price / 100,
            in: 'USD',
            precision: 2,
        );
    }

    /*
     * Gets the category title.
     */
    public function categoryTitle(): string
    {
        return $this->category->title();
    }

    /**
     * Get the property that owns the image.
     *
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
