<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\PricingDetailBuilder;
use App\Collections\PricingDetailCollection;
use App\Enums\LocaleEnum;
use App\Enums\PricingDetailCategoryEnum;
use App\Policies\PricingDetailPolicy;
use Carbon\CarbonImmutable;
use Database\Factories\PricingDetailFactory;
use Illuminate\Database\Eloquent\Attributes\CollectedBy;
use Illuminate\Database\Eloquent\Attributes\Hidden;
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
 * @property-read int $id
 * @property-read string $uuid
 * @property-read string $name
 * @property-read string|null $description
 * @property-read PricingDetailCategoryEnum $category
 * @property-read int $price
 * @property-read int $property_id
 * @property-read CarbonImmutable|null $created_at
 * @property-read CarbonImmutable|null $updated_at
 * @property-read Property $property
 */
#[Table('pricing_details')]
#[Unguarded]
#[Hidden(['id', 'property_id'])]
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
     * @return array<string, string>
     */
    protected function casts(): array // @pest-arch-ignore-line
    {
        return [
            'id' => 'integer',
            'uuid' => 'string',
            'name' => 'string',
            'description' => 'string',
            'category' => PricingDetailCategoryEnum::class,
            'price' => 'integer',
            'property_id' => 'integer',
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
        return $this->doesntHavePrice()
            ? $this->getSpecialPrice()
            : $this->getPrice();
    }

    public function hasPrice(): bool
    {
        return $this->price !== 0;
    }

    public function doesntHavePrice(): bool
    {
        return ! $this->hasPrice();
    }

    public function getSpecialPrice(): string
    {
        return $this->category->getSpecialPrice();
    }

    public function getPrice(): string
    {
        /**
         * Dollars are written the American way in every language.
         *
         * @var string
         */
        return Number::currency(
            number: $this->price / 100,
            in: 'USD',
            locale: LocaleEnum::English->value,
            precision: 2,
        );
    }

    public function categoryTitle(): string
    {
        return $this->category->title();
    }

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
