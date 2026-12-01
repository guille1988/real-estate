<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\StatsData;
use App\Enums\ChangeTypeEnum;
use App\Exceptions\ModelWithoutMonthlyStatsException;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;
use Throwable;

final readonly class GetMonthlyStats
{
    public function __construct(private GetCountChangeBetweenMonths $action) {}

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

        throw_if(is_null($name), ModelWithoutMonthlyStatsException::class);

        $now = now()->toImmutable();

        $startOfMonth = $now->startOfMonth();

        $startOfLastMonth = $now->subMonthNoOverflow()
            ->startOfMonth();

        $endOfLastMonth = $now->subMonthNoOverflow()
            ->endOfMonth();

        $countOfLastMonth = $model::query()
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        $countOfThisMonth = $model::query()
            ->whereBetween('created_at', [$startOfMonth, $now])
            ->count();

        $change = $this->action->execute(
            $countOfThisMonth,
            $countOfLastMonth,
        );

        $changeType = $countOfThisMonth > $countOfLastMonth
            ? ChangeTypeEnum::Increase
            : ChangeTypeEnum::Decrease;

        /**
         * @var string $stat
         */
        $stat = Number::format($countOfThisMonth);

        /**
         * @var string $previousStat
         */
        $previousStat = Number::format($countOfLastMonth);

        return StatsData::from([
            'name' => $name,
            'stat' => $stat,
            'previous_stat' => $previousStat,
            'change' => $change,
            'change_type' => $changeType,
        ]);
    }
}
