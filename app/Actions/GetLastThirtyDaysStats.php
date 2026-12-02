<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\StatsData;
use App\Enums\ChangeTypeEnum;
use App\Exceptions\ModelWithoutStatsException;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;
use Throwable;

// The records of the last thirty days against the thirty before, so the comparison is fair whatever the day of the month.
final readonly class GetLastThirtyDaysStats
{
    private const int DAYS = 30;

    public function __construct(private GetCountChangeBetweenPeriods $action) {}

    /**
     * @param  class-string<Model>  $model
     *
     * @throws Throwable
     */
    public function execute(string $model): StatsData
    {
        $name = match ($model) {
            Subscriber::class => __('admin.dashboard.stats.subscribers'),
            ContactMessage::class => __('admin.dashboard.stats.contact_messages'),
            default => null,
        };

        throw_if(is_null($name), ModelWithoutStatsException::class);

        $now = now()->toImmutable();

        $startOfThisPeriod = $now->subDays(self::DAYS);

        $startOfPreviousPeriod = $startOfThisPeriod->subDays(self::DAYS);

        $countOfPreviousPeriod = $model::query()
            ->where('created_at', '>', $startOfPreviousPeriod)
            ->where('created_at', '<=', $startOfThisPeriod)
            ->count();

        $countOfThisPeriod = $model::query()
            ->where('created_at', '>', $startOfThisPeriod)
            ->where('created_at', '<=', $now)
            ->count();

        $change = $this->action->execute(
            $countOfThisPeriod,
            $countOfPreviousPeriod,
        );

        $changeType = match (true) {
            $countOfThisPeriod > $countOfPreviousPeriod => ChangeTypeEnum::Increase,
            $countOfThisPeriod < $countOfPreviousPeriod => ChangeTypeEnum::Decrease,
            default => ChangeTypeEnum::Unchanged,
        };

        /**
         * @var string $stat
         */
        $stat = Number::format($countOfThisPeriod);

        /**
         * @var string $previousStat
         */
        $previousStat = Number::format($countOfPreviousPeriod);

        return StatsData::from([
            'name' => $name,
            'stat' => $stat,
            'previous_stat' => $previousStat,
            'change' => $change,
            'change_type' => $changeType,
        ]);
    }
}
