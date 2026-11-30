<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Data\AdminCredentialsData;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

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
            'thumbnail' => null,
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
}
