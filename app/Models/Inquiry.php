<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\InquiryBuilder;
use App\Policies\InquiryPolicy;
use Carbon\CarbonImmutable;
use Database\Factories\InquiryFactory;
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

/**
 * @property-read int $id
 * @property-read string $uuid
 * @property-read string $first_name
 * @property-read string $last_name
 * @property-read string $email
 * @property-read string $phone
 * @property-read string|null $message
 * @property-read int $property_id
 * @property-read CarbonImmutable|null $read_at
 * @property-read CarbonImmutable|null $created_at
 * @property-read CarbonImmutable|null $updated_at
 * @property-read Property $property
 */
#[Table('inquiries')]
#[Unguarded]
#[Hidden(['id', 'property_id'])]
#[RouteKey('uuid')]
#[UseEloquentBuilder(InquiryBuilder::class)]
#[UseFactory(InquiryFactory::class)]
#[UsePolicy(InquiryPolicy::class)]
final class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory, HasUuids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array // @pest-arch-ignore-line
    {
        return [
            'id' => 'integer',
            'uuid' => 'string',
            'first_name' => 'string',
            'last_name' => 'string',
            'email' => 'string',
            'phone' => 'string',
            'message' => 'string',
            'read_at' => 'datetime',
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

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function getMessage(): string
    {
        return $this->message ?? 'No message provided.';
    }

    public function unread(): bool
    {
        return is_null($this->read_at);
    }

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
