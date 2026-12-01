<?php

declare(strict_types=1);

use App\Actions\GetLastTwelveMonthsMessages;
use App\Enums\LocaleEnum;
use App\Models\PropertyMessage;

use function Pest\Laravel\travelTo;

it('labels each of the last twelve months once, even on a day the earlier months do not have', function (string $today, string $firstMonth): void {
    travelTo($today);

    $labels = app(GetLastTwelveMonthsMessages::class)
        ->execute()
        ->labels;

    expect($labels)->toHaveCount(12)
        ->and($labels->unique())->toHaveCount(12)
        ->and($labels->first())->toBe($firstMonth)
        ->and($labels->last())->toBe(now()->format("M 'y"));
})->with([
    'the 29th of November, past a February of 28 days' => ['2026-11-29 12:00:00', "Dec '25"],
    'the 31st of March, past an April of 30 days' => ['2026-03-31 12:00:00', "Apr '25"],
    'the 31st of December' => ['2026-12-31 12:00:00', "Jan '26"],
]);

it('counts the messages of the oldest of the twelve months on the last day of a month', function (): void {
    travelTo('2026-03-31 12:00:00');

    PropertyMessage::factory()
        ->create(['created_at' => '2025-04-15 10:00:00']);

    $counts = app(GetLastTwelveMonthsMessages::class)
        ->execute()
        ->counts;

    expect($counts->first())->toBe(1);
});

it('names the months in the language of the page', function (): void {
    travelTo('2026-03-31 12:00:00');

    $englishMonth = now()->translatedFormat("M 'y");

    app()->setLocale(LocaleEnum::Spanish->value);

    $labels = app(GetLastTwelveMonthsMessages::class)
        ->execute()
        ->labels;

    expect($labels->last())->toBe(now()->translatedFormat("M 'y"))
        ->and($labels->last())->not->toBe($englishMonth);
});
