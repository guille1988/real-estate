<?php

declare(strict_types=1);

use App\Actions\GetTotalUnreadMessagesStats;
use App\Models\ContactMessage;
use App\Models\Inquiry;
use App\Models\PropertyMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->use(RefreshDatabase::class);

it('counts the unread messages of the three kinds over all of them.', function (): void {
    ContactMessage::factory(2)->create(['read_at' => null]);
    ContactMessage::factory()->create(['read_at' => now()]);

    PropertyMessage::factory(3)->create(['read_at' => null]);
    PropertyMessage::factory(2)->create(['read_at' => now()]);

    Inquiry::factory()->create(['read_at' => null]);
    Inquiry::factory(4)->create(['read_at' => now()]);

    $stats = app(GetTotalUnreadMessagesStats::class)->execute();

    expect($stats->stat)->toBe('6')
        ->and($stats->previousStat)->toBe('13')
        ->and($stats->change)->toBeNull()
        ->and($stats->changeType)->toBeNull();
});

it('reports zero when there are no messages.', function (): void {
    $stats = app(GetTotalUnreadMessagesStats::class)->execute();

    expect($stats->stat)->toBe('0')
        ->and($stats->previousStat)->toBe('0');
});
