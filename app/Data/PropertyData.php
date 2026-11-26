<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\PropertyAreaRangeEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyPriceRangeEnum;
use App\Enums\PropertyTypeEnum;
use BackedEnum;
use Illuminate\Support\Collection;

final readonly class PropertyData extends AbstractData
{
    public function __construct(
        public ?int $page = null,
        public ?string $search = null,
        public ?PropertyLocationEnum $location = null,
        public ?PropertyTypeEnum $type = null,
        public ?PropertyPriceRangeEnum $price = null,
        public ?PropertyAreaRangeEnum $area = null,
        public ?bool $isFeatured = null,
    ) {}

    /**
     * The filters as the frontend reads them.
     *
     * @return array<string, bool|int|string|null>
     */
    public function toFilters(): array
    {
        return [
            'page' => $this->page,
            'search' => $this->search,
            'location' => $this->location?->toFrontend(),
            'type' => $this->type?->toFrontend(),
            'price' => $this->price?->value,
            'area' => $this->area?->value,
            'is_featured' => $this->isFeatured,
        ];
    }

    /*
     * A search by text is never kept in the cache: its texts have no end.
     */
    public function isCacheable(): bool
    {
        return is_null($this->search);
    }

    /*
     * Check if the field is not null.
     */
    public function isNotNull(string $field): bool
    {
        return ! is_null($this->$field);
    }

    /**
     * Get the price of the data.
     *
     * @return Collection<int, int<min, -1>|int<1, max>>|null
     */
    public function getPrice(): ?Collection
    {
        return $this->price?->collect();
    }

    /**
     * Get the area of the data.
     *
     * @return Collection<int, int<min, -1>|int<1, max>>|null
     */
    public function getArea(): ?Collection
    {
        return $this->area?->collect();
    }

    /*
     * Get the cache key for the data.
     */
    public function getCacheKey(): string
    {
        $key = collect($this->toArray())
            ->filter(fn (mixed $value): bool => isset($value))
            ->map(function (mixed $value, string $key): string {
                if ($value instanceof BackedEnum) {
                    $value = $value->value;
                }

                if (is_bool($value)) {
                    $value = $value
                        ? 'true'
                        : 'false';
                }

                /**
                 * @var string $value
                 */
                return "$key:$value";
            })->implode('_');

        $prefix = empty($key)
            ? ''
            : "_$key";

        return "properties$prefix";
    }
}
