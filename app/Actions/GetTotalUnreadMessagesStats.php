<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\StatsData;
use App\Models\ContactMessage;
use App\Models\Inquiry;
use App\Models\PropertyMessage;

final readonly class GetTotalUnreadMessagesStats
{
    public function execute(): StatsData
    {
        $total = ContactMessage::query()->count()
            + PropertyMessage::query()->count()
            + Inquiry::query()->count();

        $unreadContactMessages = ContactMessage::query()
            ->whereNull('read_at')
            ->count();

        $unreadPropertyMessages = PropertyMessage::query()
            ->whereNull('read_at')
            ->count();

        $unreadInquiries = Inquiry::query()
            ->whereNull('read_at')
            ->count();

        $unread = $unreadContactMessages + $unreadPropertyMessages + $unreadInquiries;

        return StatsData::from([
            'name' => 'Total Unread Messages (Contact + Property + Inquiry)',
            'stat' => (string) $unread,
            'previous_stat' => (string) $total,
            'change' => null,
            'change_type' => null,
        ]);
    }
}
