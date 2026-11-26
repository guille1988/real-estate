<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\GetContactMessagesStats;
use App\Actions\GetLastSevenDaysMessages;
use App\Actions\GetLastTwelveMonthsMessages;
use App\Actions\GetSubscribersStats;
use App\Actions\GetTotalUnreadMessagesStats;
use App\Data\Admin\StatsData;
use App\Enums\PageEnum;
use Inertia\Response;

final class DashboardController
{
    public function __invoke(
        GetLastTwelveMonthsMessages $getLastTwelveMonthsMessages,
        GetLastSevenDaysMessages $getLastSevenDaysMessages,
        GetSubscribersStats $getSubscribersStats,
        GetContactMessagesStats $getContactMessagesStats,
        GetTotalUnreadMessagesStats $getTotalUnreadMessagesStats,
    ): Response {
        return inertia()->render(PageEnum::AdminDashboard->value, [
            'last_twelve_months_messages' => fn (): array => $getLastTwelveMonthsMessages->execute()->toArray(),
            'last_seven_days_messages' => fn (): array => $getLastSevenDaysMessages->execute()->toArray(),
            'stats' => fn (): array => array_map(
                fn (StatsData $stats): array => $stats->toStat(),
                [
                    $getSubscribersStats->execute(),
                    $getContactMessagesStats->execute(),
                    $getTotalUnreadMessagesStats->execute(),
                ],
            ),
        ]);
    }
}
