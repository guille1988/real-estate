<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\ChartData;
use App\Models\Inquiry;
use App\Models\PropertyMessage;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

final readonly class GetLastTwelveMonthsMessages
{
    public function execute(): ChartData
    {
        $now = now()->toImmutable();

        $baseMonths = collect(range(0, 11))
            ->mapWithKeys(function (int $month) use ($now): array {
                $yearMonth = $now->subMonthsNoOverflow(11 - $month)->format('Y-m');

                return [$yearMonth => 0];
            });

        /** @var Collection<string,int> $propertyMessages */
        $propertyMessages = PropertyMessage::query()
            ->lastTwelveMonths($now)
            ->pluck('total', 'period');

        /** @var Collection<string,int> $inquiries */
        $inquiries = Inquiry::query()
            ->lastTwelveMonths($now)
            ->pluck('total', 'period');

        /** @var Collection<string,int> $lastTwelveMonthsTotal */
        $lastTwelveMonthsTotal = $baseMonths->map(function (int $zero, string $yearMonth) use ($propertyMessages, $inquiries): int {
            return $propertyMessages->get($yearMonth, 0) + $inquiries->get($yearMonth, 0);
        });

        /** @var Collection<int,string> $keys */
        $keys = $lastTwelveMonthsTotal->keys();

        /** @var Collection<int, string> $rawLabels */
        $rawLabels = $keys->map(function (string $yearMonth): string {
            /** @var CarbonImmutable $date */
            $date = Date::createFromFormat('!Y-m', $yearMonth);

            return $date->translatedFormat("M 'y");
        })->values();

        return ChartData::from([
            'labels' => $rawLabels,
            'counts' => $lastTwelveMonthsTotal->values(),
        ]);
    }
}
