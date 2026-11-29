<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\ContactMessageBuilder;
use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Policies\ContactMessagePolicy;
use Carbon\CarbonImmutable;
use Database\Factories\ContactMessageFactory;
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

/**
 * @property-read int $id
 * @property-read string $uuid
 * @property-read string $first_name
 * @property-read string $last_name
 * @property-read string $email
 * @property-read string $phone
 * @property-read ContactMessageInquiryTypeEnum $inquiry_type
 * @property-read ContactMessageSourceEnum $source
 * @property-read string|null $message
 * @property-read CarbonImmutable|null $read_at
 * @property-read CarbonImmutable|null $created_at
 * @property-read CarbonImmutable|null $updated_at
 */
#[Table('contact_messages')]
#[Unguarded]
#[Hidden('id')]
#[RouteKey('uuid')]
#[UseEloquentBuilder(ContactMessageBuilder::class)]
#[UseFactory(ContactMessageFactory::class)]
#[UsePolicy(ContactMessagePolicy::class)]
final class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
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
            'inquiry_type' => ContactMessageInquiryTypeEnum::class,
            'source' => ContactMessageSourceEnum::class,
            'message' => 'string',
            'read_at' => 'datetime',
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
         * @var self $contactMessage
         */
        $contactMessage = $this->fresh();

        return $contactMessage;
    }
}
