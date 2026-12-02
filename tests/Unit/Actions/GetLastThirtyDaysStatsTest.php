<?php

declare(strict_types=1);

use App\Actions\GetLastThirtyDaysStats;
use App\Data\Admin\StatsData;
use App\Enums\ChangeTypeEnum;
use App\Exceptions\ModelWithoutStatsException;
use App\Models\ContactMessage;
use App\Models\Property;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Number;

use function Pest\Laravel\travelTo;

it('compares the last thirty days with the thirty before', function (Factory $factory, string $name, int $before, int $last, ChangeTypeEnum $changeType): void {
    travelTo('2026-12-03 12:00:00');

    $factory
        ->count($before)
        ->create(['created_at' => now()->subDays(45)]);

    $factory
        ->count($last)
        ->create(['created_at' => now()->subDays(10)]);

    $data = app(GetLastThirtyDaysStats::class)->execute($factory->modelName());

    expect($data->name)->toBe($name)
        ->and($data->stat)->toBe(Number::format($last))
        ->and($data->previousStat)->toBe(Number::format($before))
        ->and($data->changeType)->toBe($changeType)
        ->and($data->change)->toBe(Number::percentage((($last - $before) / $before) * 100));
})->with([
    'subscribers' => [
        fn (): Factory => Subscriber::factory(),
        fn (): string => __('admin.dashboard.stats.subscribers'),
    ],
    'contact messages' => [
        fn (): Factory => ContactMessage::factory(),
        fn (): string => __('admin.dashboard.stats.contact_messages'),
    ],
])->with([
    'more than before' => [3, 5, ChangeTypeEnum::Increase],
    'fewer than before' => [6, 2, ChangeTypeEnum::Decrease],
    'as many as before' => [4, 4, ChangeTypeEnum::Unchanged],
]);

it('counts thirty days back from today, whatever the day of the month', function (): void {
    travelTo('2026-12-03 12:00:00');

    // Early in December: what came in November is still within the last thirty days.
    ContactMessage::factory()
        ->count(2)
        ->create(['created_at' => '2026-11-15 10:00:00']);

    ContactMessage::factory()
        ->create(['created_at' => '2026-12-02 10:00:00']);

    $data = app(GetLastThirtyDaysStats::class)->execute(ContactMessage::class);

    expect($data->stat)->toBe(Number::format(3))
        ->and($data->previousStat)->toBe(Number::format(0));
});

it('puts a record of exactly thirty days ago in the period before, and leaves out one older than sixty', function (): void {
    travelTo('2026-12-03 12:00:00');

    ContactMessage::factory()
        ->create(['created_at' => now()->subDays(30)]);

    ContactMessage::factory()
        ->create(['created_at' => now()->subDays(61)]);

    $data = app(GetLastThirtyDaysStats::class)->execute(ContactMessage::class);

    expect($data->stat)->toBe(Number::format(0))
        ->and($data->previousStat)->toBe(Number::format(1));
});

it('shows no change, not a decrease, when both periods have nothing', function (): void {
    $data = app(GetLastThirtyDaysStats::class)->execute(ContactMessage::class);

    expect($data->changeType)->toBe(ChangeTypeEnum::Unchanged)
        ->and($data->change)->toBe(Number::percentage(0));
});

it('refuses a model the dashboard has no card of stats for', function (): void {
    expect(fn (): StatsData => app(GetLastThirtyDaysStats::class)->execute(Property::class))
        ->toThrow(ModelWithoutStatsException::class);
});
