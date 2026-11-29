<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\PropertyMessageBuilder;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyTypeEnum;
use App\Policies\PropertyMessagePolicy;
use Carbon\CarbonImmutable;
use Database\Factories\PropertyMessageFactory;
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
 * @property-read PropertyLocationEnum $location
 * @property-read PropertyTypeEnum $property_type
 * @property-read PropertyMessageBudgetEnum $budget
 * @property-read int $bedrooms
 * @property-read int $bathrooms
 * @property-read string|null $message
 * @property-read CarbonImmutable|null $read_at
 * @property-read CarbonImmutable|null $created_at
 * @property-read CarbonImmutable|null $updated_at
 */
#[Table('property_messages')]
#[Unguarded]
#[Hidden('id')]
#[RouteKey('uuid')]
#[UseEloquentBuilder(PropertyMessageBuilder::class)]
#[UseFactory(PropertyMessageFactory::class)]
#[UsePolicy(PropertyMessagePolicy::class)]
final class PropertyMessage extends Model
{
    /** @use HasFactory<PropertyMessageFactory> */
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
            'location' => PropertyLocationEnum::class,
            'property_type' => PropertyTypeEnum::class,
            'budget' => PropertyMessageBudgetEnum::class,
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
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
         * @var self $propertyMessage
         */
        $propertyMessage = $this->fresh();

        return $propertyMessage;
    }
}
