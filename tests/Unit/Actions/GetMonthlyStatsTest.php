<?php

declare(strict_types=1);

use App\Actions\GetMonthlyStats;
use App\Data\Admin\StatsData;
use App\Enums\ChangeTypeEnum;
use App\Exceptions\ModelWithoutMonthlyStatsException;
use App\Models\ContactMessage;
use App\Models\Property;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Number;

use function Pest\Laravel\travelTo;

it('returns increase when this month exceeds the previous one', function (Factory $factory, string $name): void {
    travelTo('2025-01-15 12:00:00');

    $now = now()->toImmutable();

    $decDay = $now->subMonth()
        ->startOfMonth()
        ->addDays(10);

    $factory
        ->count($firstCount = 3)
        ->create([
            'created_at' => $decDay,
            'updated_at' => $decDay,
        ]);

    $factory
        ->count($secondCount = 5)
        ->create([
            'created_at' => $now->startOfMonth()->addDays(2),
            'updated_at' => $now->startOfMonth()->addDays(2),
        ]);

    $data = app(GetMonthlyStats::class)->execute($factory->modelName());

    expect($data->name)
        ->toBe($name)
        ->and($data->stat)
        ->toBe(Number::format($secondCount))
        ->and($data->previousStat)
        ->toBe(Number::format($firstCount))
        ->and($data->changeType)
        ->toBe(ChangeTypeEnum::Increase)
        ->and($data->change)
        ->toBe(Number::percentage((($secondCount - $firstCount) / $firstCount) * 100));
})->with([
    'subscribers' => [
        fn (): Factory => Subscriber::factory(),
        fn (): string => __('admin.dashboard.stats.subscribers'),
    ],
    'contact messages' => [
        fn (): Factory => ContactMessage::factory(),
        fn (): string => __('admin.dashboard.stats.contact_messages'),
    ],
]);

it('returns decrease when this month is less than the previous one', function (Factory $factory, string $name): void {
    travelTo('2025-02-15 12:00:00');

    $now = now()->toImmutable();

    $janDay = $now->subMonth()
        ->startOfMonth()
        ->addDays(3);

    $factory
        ->count($firstCount = 6)
        ->create([
            'created_at' => $janDay,
            'updated_at' => $janDay,
        ]);

    $factory
        ->count($secondCount = 2)
        ->create([
            'created_at' => $now->startOfMonth()->addDays(7),
            'updated_at' => $now->startOfMonth()->addDays(7),
        ]);

    $data = app(GetMonthlyStats::class)->execute($factory->modelName());

    expect($data->name)
        ->toBe($name)
        ->and($data->stat)
        ->toBe(Number::format($secondCount))
        ->and($data->previousStat)
        ->toBe(Number::format($firstCount))
        ->and($data->changeType)
        ->toBe(ChangeTypeEnum::Decrease)
        ->and($data->change)
        ->toBe(Number::percentage((($secondCount - $firstCount) / $firstCount) * 100));
})->with([
    'subscribers' => [
        fn (): Factory => Subscriber::factory(),
        fn (): string => __('admin.dashboard.stats.subscribers'),
    ],
    'contact messages' => [
        fn (): Factory => ContactMessage::factory(),
        fn (): string => __('admin.dashboard.stats.contact_messages'),
    ],
]);

it('compares with the month before on the last day of a month longer than it', function (): void {
    travelTo('2026-03-31 12:00:00');

    ContactMessage::factory()
        ->create(['created_at' => '2026-02-15 10:00:00']);

    ContactMessage::factory()
        ->count(2)
        ->create(['created_at' => '2026-03-10 10:00:00']);

    $data = app(GetMonthlyStats::class)->execute(ContactMessage::class);

    expect($data->stat)->toBe(Number::format(2))
        ->and($data->previousStat)->toBe(Number::format(1));
});

it('refuses a model the dashboard has no card of monthly stats for', function (): void {
    expect(fn (): StatsData => app(GetMonthlyStats::class)->execute(Property::class))
        ->toThrow(ModelWithoutMonthlyStatsException::class);
});
