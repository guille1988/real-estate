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
    /**
     * The current password being used by the factory.
     */
    private static ?string $password = null;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => self::$password ??= bcrypt('password'),
            'thumbnail' => null,
            'is_admin' => false,
        ];
    }

    /**
     * Defines an admin state.
     */
    public function admin(): self
    {
        return $this->state([
            ...AdminCredentialsData::fromConfig()->toArray(),
            'email_verified_at' => now(),
            'is_admin' => true,
        ]);
    }
}
