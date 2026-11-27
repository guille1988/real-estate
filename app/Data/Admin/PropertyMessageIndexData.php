<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Data\Traits\SortsListing;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyMessageSortEnum;
use App\Enums\PropertyTypeEnum;
use App\Enums\SortDirectionEnum;

final readonly class PropertyMessageIndexData extends AbstractData
{
    use SortsListing;

    public function __construct(
        public ?bool $read,
        public ?PropertyTypeEnum $propertyType,
        public ?PropertyMessageBudgetEnum $budget,
        public ?int $page = null,
        public ?string $search = null,
        public ?PropertyMessageSortEnum $sort = null,
        public ?SortDirectionEnum $direction = null,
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
            'read' => $this->read,
            'propertyType' => $this->propertyType?->toFrontend(),
            'budget' => $this->budget?->value,
        ];
    }
}
