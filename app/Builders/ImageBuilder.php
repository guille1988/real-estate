<?php

declare(strict_types=1);

namespace App\Builders;

use App\Data\Admin\ImageData;
use App\Enums\ImageQualityEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @template TModel of Model
 *
 * @extends Builder<TModel>
 */
final class ImageBuilder extends Builder
{
    /**
     * @return self<TModel>
     */
    public function whereDefault(): self
    {
        return $this->where('is_default', true);
    }

    /**
     * An image stored in a format the configuration no longer asks for, in any of its qualities.
     *
     * @return self<TModel>
     */
    public function whereFormatIsOutdated(): self
    {
        return $this->where(function (self $query): void {
            $query->whereNot('low_quality_format', ImageQualityEnum::Low->getFormat())
                ->orWhereNot('high_quality_format', ImageQualityEnum::High->getFormat());
        });
    }

    /**
     * @return self<TModel>
     */
    public function forIndexing(ImageData $data): self
    {
        return $this->with('property:id,uuid,title')
            ->when(isset($data->search), function (self $query) use ($data): void {
                $query->whereRelation('property', 'title', 'like', str($data->search)->prepareForLikeClause());
            })->when(isset($data->isDefault), function (self $query) use ($data): void {
                $query->where('is_default', $data->isDefault);
            })
            ->orderBy($data->getSort(), $data->getDirection())
            ->orderBy('id');
    }
}
