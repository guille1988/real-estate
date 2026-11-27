<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Data\Traits\SortsListing;
use App\Enums\PricingDetailCategoryEnum;
use App\Enums\PricingDetailSortEnum;
use App\Enums\SortDirectionEnum;

final readonly class PricingDetailIndexData extends AbstractData
{
    use SortsListing;

    public function __construct(
        public ?int $page = null,
        public ?string $search = null,
        public ?PricingDetailSortEnum $sort = null,
        public ?SortDirectionEnum $direction = null,
        public ?PricingDetailCategoryEnum $category = null,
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
            'category' => $this->category?->toFrontend(),
        ];
    }
}
