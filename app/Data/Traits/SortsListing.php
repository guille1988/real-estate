<?php

declare(strict_types=1);

namespace App\Data\Traits;

use App\Enums\SortDirectionEnum;

/**
 * The order of a listing of the panel: by id, from the first
 * to the last, unless the request asks for another one.
 */
trait SortsListing
{
    public function getSort(): string
    {
        return $this->sort->value ?? 'id';
    }

    /**
     * @return 'asc'|'desc'
     */
    public function getDirection(): string
    {
        return ($this->direction ?? SortDirectionEnum::Asc)->value;
    }
}
