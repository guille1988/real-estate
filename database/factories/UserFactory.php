<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Data\AdminCredentialsData;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Laravel\Fortify\RecoveryCode;
use Laravel\Fortify\TwoFactorAuthenticationProvider;

/**
 * @extends Factory<User>
 */
final class UserFactory extends Factory
{
    private static ?string $password = null;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()
                ->unique()
                ->safeEmail(),
            'password' => self::$password ??= bcrypt('password'),
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'thumbnail' => null,
            'locale' => null,
            'appearance' => null,
            'is_admin' => false,
        ];
    }

    public function admin(): self
    {
        return $this->state([
            ...AdminCredentialsData::fromConfig()->toArray(),
            'is_admin' => true,
        ]);
    }

    // The second step of the login on and confirmed, as Fortify leaves it once the person turns it on.
    public function withTwoFactor(): self
    {
        return $this->state(function (): array {
            $secret = app(TwoFactorAuthenticationProvider::class)->generateSecretKey();

            $recoveryCodes = collect()
                ->times(8, fn (): string => RecoveryCode::generate())
                ->toJson();

            return [
                'two_factor_secret' => encrypt($secret),
                'two_factor_recovery_codes' => encrypt($recoveryCodes),
                'two_factor_confirmed_at' => now(),
            ];
        });
    }
}
