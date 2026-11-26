<?php

declare(strict_types=1);

namespace App\Data;

final readonly class HomeData extends AbstractData
{
    public function __construct(
        public ?int $page = null,
    ) {}

    /*
     * Get the cache key for the data.
     */
    public function getCacheKey(): string
    {
        $tag = 'featured_properties';

        if (is_int($this->page)) {
            $tag .= "_page:$this->page";
        }

        return $tag;
    }
}
