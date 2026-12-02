<?php

declare(strict_types=1);

namespace App\Builders;

use App\Data\Admin\PropertyIndexData;
use App\Data\PropertyData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @template TModel of Model
 *
 * @extends Builder<TModel>
 */
final class PropertyBuilder extends Builder
{
    /**
     * @return self<TModel>
     */
    public function whereFeatured(): self
    {
        return $this->where('is_featured', true);
    }

    /**
     * @return self<TModel>
     */
    public function featured(): self
    {
        $columns = [
            'id',
            'uuid',
            'caption',
            'title',
            'description',
            'type',
            'bathrooms',
            'bedrooms',
            'price',
        ];

        return $this->select($columns)
            ->with('defaultImage:id,uuid,low_quality_format,high_quality_format,property_id')
            ->withCount(['amenities', 'images', 'pricingDetails'])
            ->whereFeatured()
            ->orderBy('id');
    }

    /**
     * @return self<TModel>
     */
    public function search(PropertyData $data): self
    {
        $columns = [
            'id',
            'uuid',
            'caption',
            'title',
            'description',
            'type',
            'bathrooms',
            'bedrooms',
            'price',
        ];

        return $this->select($columns)
            ->with('defaultImage:id,uuid,low_quality_format,high_quality_format,property_id')
            ->withCount(['amenities', 'images', 'pricingDetails'])
            ->when(isset($data->search), function (self $query) use ($data): void {
                $query->whereAny(['title', 'caption'], 'like', str($data->search)->prepareForLikeClause());
            })->when(isset($data->location), function (self $query) use ($data): void {
                $query->where('location', $data->location);
            })->when(isset($data->type), function (self $query) use ($data): void {
                $query->where('type', $data->type);
            })->when(
                isset($data->price),
                function (self $query) use ($data): void {
                    /**
                     * @var Collection<int, int<min, -1>|int<1, max>> $price
                     */
                    $price = $data->getPrice();

                    $query->where('price', '>=', $price->first())
                        ->when($price->count() > 1, function (self $subQuery) use ($price): void {
                            $subQuery->where('price', '<=', $price->last());
                        });
                },
            )->when(
                isset($data->area),
                function (self $query) use ($data): void {
                    /**
                     * @var Collection<int, int<min, -1>|int<1, max>> $area
                     */
                    $area = $data->getArea();

                    $query->where('area', '>=', $area->first())
                        ->when($area->count() > 1, function (self $subQuery) use ($area): void {
                            $subQuery->where('area', '<=', $area->last());
                        }
                        );
                },
            )->when(isset($data->isFeatured), function (self $query) use ($data): void {
                $query->where('is_featured', $data->isFeatured);
            })->orderBy('id');
    }

    /**
     * @return self<TModel>
     */
    public function forIndexing(PropertyIndexData $data): self
    {
        $columns = [
            'id',
            'uuid',
            'title',
            'type',
            'bathrooms',
            'bedrooms',
            'price',
            'is_featured',
        ];

        return $this->with('defaultImage:id,uuid,low_quality_format,high_quality_format,property_id')
            ->select($columns)
            ->when(isset($data->search), function (self $query) use ($data): void {
                $query->whereLike('title', str($data->search)->prepareForLikeClause());
            })->when(isset($data->bathrooms), function (self $query) use ($data): void {
                $query->where('bathrooms', $data->bathrooms);
            })->when(isset($data->bedrooms), function (self $query) use ($data): void {
                $query->where('bedrooms', $data->bedrooms);
            })->when(isset($data->type), function (self $query) use ($data): void {
                $query->where('type', $data->type);
            })->when(isset($data->location), function (self $query) use ($data): void {
                $query->where('location', $data->location);
            })->when(isset($data->isFeatured), function (self $query) use ($data): void {
                $query->where('is_featured', $data->isFeatured);
            })->orderBy($data->getSort(), $data->getDirection())
            ->orderBy('id');
    }
}
