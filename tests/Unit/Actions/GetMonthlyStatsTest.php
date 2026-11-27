<?php

declare(strict_types=1);

use App\Actions\GetMonthlyStats;
use App\Enums\ChangeTypeEnum;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;

pest()->use(RefreshDatabase::class);

it('returns increase when this month exceeds the previous one.', function (string $model): void {
    $now = CarbonImmutable::create(2025, 1, 15, 12);

    Carbon::setTestNow($now);

    $decDay = $now->subMonth()
        ->startOfMonth()
        ->addDays(10);

    $model::factory()
        ->count($firstCount = 3)
        ->create([
            'created_at' => $decDay,
            'updated_at' => $decDay,
        ]);

    $model::factory()
        ->count($secondCount = 5)
        ->create([
            'created_at' => $now->startOfMonth()->addDays(2),
            'updated_at' => $now->startOfMonth()->addDays(2),
        ]);

    $data = $this->app->make(GetMonthlyStats::class)->execute($model, 'The name of the card');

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
})->with([Subscriber::class, ContactMessage::class]);

it('returns decrease when this month is less than the previous one.', function (string $model): void {
    $now = CarbonImmutable::create(2025, 2, 15, 12);

    Carbon::setTestNow($now);

    $janDay = $now->subMonth()
        ->startOfMonth()
        ->addDays(3);

    $model::factory()
        ->count($firstCount = 6)
        ->create([
            'created_at' => $janDay,
            'updated_at' => $janDay,
        ]);

    $model::factory()
        ->count($secondCount = 2)
        ->create([
            'created_at' => $now->startOfMonth()->addDays(7),
            'updated_at' => $now->startOfMonth()->addDays(7),
        ]);

    $data = $this->app->make(GetMonthlyStats::class)->execute($model, 'The name of the card');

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
})->with([Subscriber::class, ContactMessage::class]);
