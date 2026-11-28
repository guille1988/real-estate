<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\PropertyMessage;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

final class PropertyMessageSeeder extends Seeder
{
    /**
     * @var array<int, int>
     */
    private const array LAST_TWELVE_MONTHS_MAPPING = [
        1 => 16,
        2 => 22,
        3 => 18,
        4 => 24,
        5 => 20,
        6 => 26,
        7 => 28,
        8 => 29,
        9 => 30,
        10 => 43,
        11 => 54,
        12 => 68,
    ];

    /**
     * @var array<int, int>
     */
    private const array LAST_SEVEN_DAYS_MAPPING = [
        1 => 16,
        2 => 22,
        3 => 18,
        4 => 24,
        5 => 20,
        6 => 26,
        7 => 28,
    ];

    public function run(): void
    {
        // Made-up records to develop with: production has nothing to seed here.
        if (app()->isProduction()) {
            return;
        }

        $this->seedLastTwelveMonthsPropertyMessages();
        $this->seedLastSevenDaysPropertyMessages();
    }

    private function seedLastTwelveMonthsPropertyMessages(): void
    {
        foreach (self::LAST_TWELVE_MONTHS_MAPPING as $month => $count) {
            /**
             * @var CarbonImmutable $date
             */
            $date = now()->subMonths(12 - $month)
                ->startOfMonth();

            PropertyMessage::factory($count)
                ->createdOn($date)
                ->create();
        }
    }

    private function seedLastSevenDaysPropertyMessages(): void
    {
        foreach (self::LAST_SEVEN_DAYS_MAPPING as $day => $count) {
            /**
             * @var CarbonImmutable $date
             */
            $date = now()->subDays(7 - $day);

            PropertyMessage::factory($count)
                ->createdOn($date)
                ->create();
        }
    }
}
