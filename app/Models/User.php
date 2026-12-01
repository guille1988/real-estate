<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AppearanceEnum;
use App\Enums\AssetEnum;
use App\Enums\LocaleEnum;
use Carbon\CarbonImmutable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Storage;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property-read int $id
 * @property-read string $uuid
 * @property-read string $name
 * @property-read string $email
 * @property-read string $password
 * @property-read string|null $two_factor_secret
 * @property-read string|null $two_factor_recovery_codes
 * @property-read CarbonImmutable|null $two_factor_confirmed_at
 * @property-read string|null $thumbnail
 * @property-read LocaleEnum|null $locale
 * @property-read AppearanceEnum|null $appearance
 * @property-read bool $is_admin
 * @property-read CarbonImmutable|null $created_at
 * @property-read CarbonImmutable|null $updated_at
 */
#[Table('users')]
#[Unguarded]
#[Hidden(['id', 'password', 'two_factor_secret', 'two_factor_recovery_codes'])]
#[RouteKey('uuid')]
#[UseFactory(UserFactory::class)]
final class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, TwoFactorAuthenticatable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array // @pest-arch-ignore-line
    {
        return [
            'id' => 'integer',
            'uuid' => 'string',
            'name' => 'string',
            'email' => 'string',
            'password' => 'hashed',
            'two_factor_secret' => 'string',
            'two_factor_recovery_codes' => 'string',
            'two_factor_confirmed_at' => 'datetime',
            'thumbnail' => 'string',
            'locale' => LocaleEnum::class,
            'appearance' => AppearanceEnum::class,
            'is_admin' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // The panel has no "remember me", so no token is ever kept.
    public function getRememberToken(): ?string
    {
        return null;
    }

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    public function getThumbnail(): string
    {
        return is_null($this->thumbnail)
            ? AssetEnum::UserPlaceholder->getUrl()
            : Storage::disk('users')->url($this->thumbnail);
    }
}
