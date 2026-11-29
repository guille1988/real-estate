<?php

declare(strict_types=1);

use App\Actions\GetMonthlyStats;
use App\Enums\ChangeTypeEnum;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Number;

it('returns increase when this month exceeds the previous one.', function (Factory $factory): void {
    $this->travelTo('2025-01-15 12:00:00');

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

    $data = $this->app->make(GetMonthlyStats::class)->execute($factory->modelName(), 'The name of the card');

    expect($data->name)
        ->toBe('The name of the card')
        ->and($data->stat)
        ->toBe(Number::format($secondCount))
        ->and($data->previousStat)
        ->toBe(Number::format($firstCount))
        ->and($data->changeType)
        ->toBe(ChangeTypeEnum::Increase)
        ->and($data->change)
        ->toBe(Number::percentage((($secondCount - $firstCount) / $firstCount) * 100));
})->with([
    'subscribers' => fn (): Factory => Subscriber::factory(),
    'contact messages' => fn (): Factory => ContactMessage::factory(),
]);

it('returns decrease when this month is less than the previous one.', function (Factory $factory): void {
    $this->travelTo('2025-02-15 12:00:00');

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

    $data = $this->app->make(GetMonthlyStats::class)->execute($factory->modelName(), 'The name of the card');

    expect($data->name)
        ->toBe('The name of the card')
        ->and($data->stat)
        ->toBe(Number::format($secondCount))
        ->and($data->previousStat)
        ->toBe(Number::format($firstCount))
        ->and($data->changeType)
        ->toBe(ChangeTypeEnum::Decrease)
        ->and($data->change)
        ->toBe(Number::percentage((($secondCount - $firstCount) / $firstCount) * 100));
})->with([
    'subscribers' => fn (): Factory => Subscriber::factory(),
    'contact messages' => fn (): Factory => ContactMessage::factory(),
]);

it('compares with the month before on the last day of a month longer than it.', function (): void {
    $this->travelTo('2026-03-31 12:00:00');

    ContactMessage::factory()
        ->create(['created_at' => '2026-02-15 10:00:00']);

    ContactMessage::factory()
        ->count(2)
        ->create(['created_at' => '2026-03-10 10:00:00']);

    $data = $this->app->make(GetMonthlyStats::class)->execute(ContactMessage::class, 'Contact messages');

    expect($data->stat)->toBe(Number::format(2))
        ->and($data->previousStat)->toBe(Number::format(1));
});
