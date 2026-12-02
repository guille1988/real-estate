<?php

declare(strict_types=1);

namespace App\Builders;

use App\Data\Admin\ContactIndexData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @template TModel of Model
 *
 * @extends Builder<TModel>
 */
final class ContactMessageBuilder extends Builder
{
    /**
     * @return self<TModel>
     */
    public function forIndexing(ContactIndexData $data): self
    {
        $columns = [
            'id',
            'uuid',
            'first_name',
            'last_name',
            'email',
            'phone',
            'inquiry_type',
            'source',
            'read_at',
        ];

        return $this->select($columns)
            ->when(isset($data->search), function (self $query) use ($data): void {
                $query->whereAny(['first_name', 'last_name', 'email', 'phone'], 'like', str($data->search)->prepareForLikeClause());
            })->when(isset($data->read), function (self $query) use ($data): void {
                $query->when(
                    $data->read,
                    fn (self $query): self => $query->whereNotNull('read_at'),
                    fn (self $query): self => $query->whereNull('read_at'),
                );
            })->when(isset($data->inquiryType), function (self $query) use ($data): void {
                $query->where('inquiry_type', $data->inquiryType);
            })->when(isset($data->source), function (self $query) use ($data): void {
                $query->where('source', $data->source);
            })
            ->orderBy($data->getSort(), $data->getDirection())
            ->orderBy('id');
    }
}
