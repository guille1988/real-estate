<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\GetLastSevenDaysMessages;
use App\Actions\GetLastThirtyDaysStats;
use App\Actions\GetLastTwelveMonthsMessages;
use App\Actions\GetTotalUnreadMessagesStats;
use App\Data\Admin\StatsData;
use App\Enums\PageEnum;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Inertia\Response;

final class DashboardController
{
    #[Authorize('viewDashboard')]
    public function __invoke(
        GetLastTwelveMonthsMessages $getLastTwelveMonthsMessages,
        GetLastSevenDaysMessages $getLastSevenDaysMessages,
        GetLastThirtyDaysStats $getLastThirtyDaysStats,
        GetTotalUnreadMessagesStats $getTotalUnreadMessagesStats,
    ): Response {
        $stats = fn (): array => array_map(
            fn (StatsData $statsData): array => $statsData->toStat(),
            [
                $getLastThirtyDaysStats->execute(Subscriber::class),
                $getLastThirtyDaysStats->execute(ContactMessage::class),
                $getTotalUnreadMessagesStats->execute(),
            ],
        );

        return inertia()->render(PageEnum::AdminDashboard, [
            'last_twelve_months_messages' => $getLastTwelveMonthsMessages->execute(...),
            'last_seven_days_messages' => $getLastSevenDaysMessages->execute(...),
            'stats' => $stats,
        ]);
    }
}
