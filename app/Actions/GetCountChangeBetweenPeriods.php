<?php

declare(strict_types=1);

namespace App\Actions;

use Illuminate\Support\Number;

final readonly class GetCountChangeBetweenPeriods
{
    public function execute(int $thisPeriodCount, int $previousPeriodCount): string
    {
        if ($previousPeriodCount === 0) {
            $rawChange = $thisPeriodCount === 0 ? 0 : 100;
        } else {
            $rawChange = (($thisPeriodCount - $previousPeriodCount) / $previousPeriodCount) * 100;
        }

        /**
         * @var string $change
         */
        $change = Number::percentage($rawChange);

        return $change;
    }
}
