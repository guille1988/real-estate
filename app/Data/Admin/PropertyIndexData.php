<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Enums\PaginationDirectionEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertySortEnum;
use App\Enums\PropertyTypeEnum;

final readonly class PropertyIndexData extends AbstractData
{
    public function __construct(
        public ?int $page = null,
        public ?string $search = null,
        public ?PropertySortEnum $sort = null,
        public ?PaginationDirectionEnum $direction = null,
        public ?int $bedrooms = null,
        public ?int $bathrooms = null,
        public ?PropertyTypeEnum $type = null,
        public ?PropertyLocationEnum $location = null,
        public ?bool $isFeatured = null,
    ) {}

    /*
     * Check if the field is not null.
     */
    public function isNotNull(string $field): bool
    {
        return ! is_null($this->$field);
    }

    /*
     * Get the sort field.
     */
    public function getSort(): string
    {
        return $this->sort->value ?? 'id';
    }

    /**
     * Get the direction field.
     *
     * @return 'asc'|'desc'
     */
    public function getDirection(): string
    {
        /**
         * @var PaginationDirectionEnum $direction
         */
        $direction = $this->isNotNull('direction')
            ? $this->direction
            : PaginationDirectionEnum::Asc;

        return $direction->value;
    }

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
