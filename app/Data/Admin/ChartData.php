<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use Illuminate\Support\Collection;

final readonly class ChartData extends AbstractData
{
    /**
     * @param  Collection<int, string>  $labels
     * @param  Collection<int, int>  $counts
     */
    public function __construct(
        public Collection $labels,
        public Collection $counts,
    ) {}
}
