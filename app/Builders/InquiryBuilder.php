<?php

declare(strict_types=1);

namespace App\Builders;

use App\Data\Admin\InquiryIndexData;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * @template TModel of Model
 *
 * @extends Builder<TModel>
 */
final class InquiryBuilder extends Builder
{
    /**
     * @return self<TModel>
     */
    public function forIndexing(InquiryIndexData $data): self
    {
        return $this->with('property', function (Relation $query): void {
            $query->select(['id', 'uuid', 'title'])
                ->with(['defaultImage:id,uuid,low_quality_format,high_quality_format,property_id']);
        })->when(isset($data->search), function (self $query) use ($data): void {
            $query->whereAny(['first_name', 'last_name', 'email', 'phone'], 'like', str($data->search)->prepareForLikeClause());
        })->when(isset($data->read), function (self $query) use ($data): void {
            $query->when(
                $data->read,
                fn (self $query): self => $query->whereNotNull('read_at'),
                fn (self $query): self => $query->whereNull('read_at'),
            );
        })
            ->orderBy($data->getSort(), $data->getDirection())
            ->orderBy('id');
    }

    /**
     * @return self<TModel>
     */
    public function lastTwelveMonths(CarbonImmutable $now): self
    {
        $end = $now->endOfMonth();
        $start = $end->subMonthsNoOverflow(11)->startOfMonth();

        return $this->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as period, COUNT(*) as total")
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('period')
            ->orderBy('period');
    }

    /**
     * @return self<TModel>
     */
    public function lastSevenDays(CarbonImmutable $now): self
    {
        $end = $now->endOfDay();
        $start = $end->subDays(6)->startOfDay();

        return $this->selectRaw("DATE_FORMAT(created_at, '%Y-%m-%d') as period, COUNT(*) as total")
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('period')
            ->orderBy('period');
    }
}
