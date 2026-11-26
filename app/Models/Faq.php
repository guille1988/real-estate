<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 *  @property-read int $id
 *  @property-read string $uuid
 *  @property-read string $title
 *  @property-read string $description
 *  @property-read CarbonImmutable|null $created_at
 *  @property-read CarbonImmutable|null $updated_at
 */
#[Table('faq')]
#[Unguarded]
#[RouteKey('uuid')]
#[UseFactory(FaqFactory::class)]
final class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory, HasUuids;

    /**
     * Get the fields from which will be unique.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Get the faq items for the faq.
     *
     * @return HasMany<FaqItem, $this>
     */
    public function faqItems(): HasMany
    {
        return $this->hasMany(FaqItem::class);
    }
}
