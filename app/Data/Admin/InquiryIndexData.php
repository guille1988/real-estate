<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Data\Traits\SortsListing;
use App\Enums\InquirySortEnum;
use App\Enums\SortDirectionEnum;

final readonly class InquiryIndexData extends AbstractData
{
    use SortsListing;

    public function __construct(
        public ?bool $read,
        public ?int $page = null,
        public ?string $search = null,
        public ?InquirySortEnum $sort = null,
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
        ];
    }
}
