<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Enums\PaginationDirectionEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyMessageSortEnum;
use App\Enums\PropertyTypeEnum;

final readonly class PropertyMessageIndexData extends AbstractData
{
    public function __construct(
        public ?bool $read,
        public ?PropertyTypeEnum $propertyType,
        public ?PropertyMessageBudgetEnum $budget,
        public ?int $page = null,
        public ?string $search = null,
        public ?PropertyMessageSortEnum $sort = null,
        public ?PaginationDirectionEnum $direction = null,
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
            'read' => $this->read,
            'propertyType' => $this->propertyType?->toFrontend(),
            'budget' => $this->budget?->value,
        ];
    }
}
