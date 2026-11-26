<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OfficeLocationTypeEnum;
use Carbon\CarbonImmutable;
use Database\Factories\OfficeLocationFactory;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 *  @property-read int $id
 *  @property-read string $uuid
 *  @property-read string $email
 *  @property-read OfficeLocationTypeEnum $type
 *  @property-read string $title
 *  @property-read string $address
 *  @property-read string $description
 *  @property-read string $phone
 *  @property-read string $location
 *  @property-read string $url
 *  @property-read CarbonImmutable|null $created_at
 *  @property-read CarbonImmutable|null $updated_at
 */
#[Table('office_locations')]
#[Unguarded]
#[RouteKey('uuid')]
#[UseFactory(OfficeLocationFactory::class)]
final class OfficeLocation extends Model
{
    /** @use HasFactory<OfficeLocationFactory> */
    use HasFactory, HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array // @pest-arch-ignore-line
    {
        return [
            'type' => OfficeLocationTypeEnum::class,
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
}
