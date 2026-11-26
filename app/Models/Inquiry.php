<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\InquiryBuilder;
use App\Policies\InquiryPolicy;
use Carbon\CarbonImmutable;
use Database\Factories\InquiryFactory;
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

/**
 *  @property-read int $id
 *  @property-read string $uuid
 *  @property-read string $first_name
 *  @property-read string $last_name
 *  @property-read string $email
 *  @property-read string $phone
 *  @property-read string|null $message
 *  @property-read int $property_id
 *  @property-read CarbonImmutable|null $read_at
 *  @property-read CarbonImmutable|null $created_at
 *  @property-read CarbonImmutable|null $updated_at
 */
#[Table('inquiries')]
#[Unguarded]
#[RouteKey('uuid')]
#[UseEloquentBuilder(InquiryBuilder::class)]
#[UseFactory(InquiryFactory::class)]
#[UsePolicy(InquiryPolicy::class)]
final class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory, HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array // @pest-arch-ignore-line
    {
        return [
            'read_at' => 'datetime',
        ];
    }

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
     * Get the property that owns the image.
     *
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /*
     * Returns the message.
     */
    public function getMessage(): string
    {
        return $this->message ?? 'No message provided.';
    }

    /*
     * Determines if the inquiry is unread.
     */
    public function unread(): bool
    {
        return is_null($this->read_at);
    }

    /*
     * Marks the inquiry as read
     * and returns the updated model.
     */
    public function markAsRead(): self
    {
        $this->update(['read_at' => now()]);

        /**
         * @var self $inquiry
         */
        $inquiry = $this->fresh();

        return $inquiry;
    }
}
