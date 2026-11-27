<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Data\Traits\SortsListing;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertySortEnum;
use App\Enums\PropertyTypeEnum;
use App\Enums\SortDirectionEnum;

final readonly class PropertyIndexData extends AbstractData
{
    use SortsListing;

    public function __construct(
        public ?int $page = null,
        public ?string $search = null,
        public ?PropertySortEnum $sort = null,
        public ?SortDirectionEnum $direction = null,
        public ?int $bedrooms = null,
        public ?int $bathrooms = null,
        public ?PropertyTypeEnum $type = null,
        public ?PropertyLocationEnum $location = null,
        public ?bool $isFeatured = null,
    ) {}

    /**
     * The filters go back to the browser in the links of the pages, so they are written as the frontend reads them.
     *
     * @return array<string, bool|int|string|null>
     */
    public function toQueryString(): array
    {
        return [
            'search' => $this->search,
            'sort' => $this->sort?->toFrontend(),
            'direction' => $this->direction?->toFrontend(),
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'type' => $this->type?->toFrontend(),
            'location' => $this->location?->toFrontend(),
            'isFeatured' => $this->isFeatured,
        ];
    }
}
