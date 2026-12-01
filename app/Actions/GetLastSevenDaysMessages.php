<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\ChartData;
use App\Models\Inquiry;
use App\Models\PropertyMessage;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class GetLastSevenDaysMessages
{
    public function execute(): ChartData
    {
        $now = now()->toImmutable();

        $baseDays = collect(range(0, 6))
            ->mapWithKeys(function (int $day) use ($now): array {
                $yearMonthDay = $now->subDays(6 - $day)->format('Y-m-d');

                return [$yearMonthDay => 0];
            });

        /** @var Collection<string,int> $propertyMessages */
        $propertyMessages = PropertyMessage::query()
            ->lastSevenDays($now)
            ->pluck('total', 'period');

        /** @var Collection<string,int> $inquiries */
        $inquiries = Inquiry::query()
            ->lastSevenDays($now)
            ->pluck('total', 'period');

        /** @var Collection<string,int> $lastSevenDaysTotal */
        $lastSevenDaysTotal = $baseDays->map(function (int $zero, string $yearMonthDay) use ($propertyMessages, $inquiries): int {
            return $propertyMessages->get($yearMonthDay, 0) + $inquiries->get($yearMonthDay, 0);
        });

        /** @var Collection<int,string> $keys */
        $keys = $lastSevenDaysTotal->keys();

        /** @var Collection<int, string> $rawLabels */
        $rawLabels = $keys->map(function (string $yearMonthDay): string {
            /** @var CarbonImmutable $date */
            $date = Date::createFromFormat('Y-m-d', $yearMonthDay);

            return $date->translatedFormat('D d');
        })->values();

        return ChartData::from([
            'labels' => $rawLabels,
            'counts' => $lastSevenDaysTotal->values(),
        ]);
    }
}
