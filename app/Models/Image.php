<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\ImageBuilder;
use App\Enums\ImageFormatEnum;
use App\Enums\ImageQualityEnum;
use App\Exceptions\ImageNotDeletedException;
use App\Policies\ImagePolicy;
use Carbon\CarbonImmutable;
use Database\Factories\ImageFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\UseEloquentBuilder;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * @property-read int $id
 * @property-read string $uuid
 * @property-read ImageFormatEnum $low_quality_format
 * @property-read ImageFormatEnum $high_quality_format
 * @property-read bool $is_default
 * @property-read int $property_id
 * @property-read CarbonImmutable|null $created_at
 * @property-read CarbonImmutable|null $updated_at
 * @property-read Property $property
 */
#[Table('images')]
#[Unguarded]
#[Hidden(['id', 'property_id'])]
#[RouteKey('uuid')]
#[UseEloquentBuilder(ImageBuilder::class)]
#[UseFactory(ImageFactory::class)]
#[UsePolicy(ImagePolicy::class)]
final class Image extends Model
{
    /** @use HasFactory<ImageFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array // @pest-arch-ignore-line
    {
        return [
            'id' => 'integer',
            'uuid' => 'string',
            'low_quality_format' => ImageFormatEnum::class,
            'high_quality_format' => ImageFormatEnum::class,
            'is_default' => 'boolean',
            'property_id' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    // The folder of the photo holds one file per quality, all with the same name in every photo.
    public function getFolderPath(): string
    {
        return "{$this->property->getFolderPath()}/$this->uuid";
    }

    public function getFormat(ImageQualityEnum $quality): ImageFormatEnum
    {
        return match ($quality) {
            ImageQualityEnum::Low => $this->low_quality_format,
            ImageQualityEnum::High => $this->high_quality_format,
        };
    }

    public function getFilePath(ImageQualityEnum $quality): string
    {
        return "{$this->getFolderPath()}/{$quality->getFileName($this->getFormat($quality))}";
    }

    public function getUrl(ImageQualityEnum $quality): string
    {
        return Storage::disk('images')
            ->url($this->getFilePath($quality));
    }

    public function isDefault(): bool
    {
        return $this->is_default;
    }

    /**
     * @throws Throwable
     */
    public function deleteCompletely(): void
    {
        $wasDeleted = Storage::disk('images')
            ->deleteDirectory($this->getFolderPath());

        throw_unless($wasDeleted, ImageNotDeletedException::class);

        $this->delete();
        $this->property->deleteFolderIfEmpty();
    }

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
