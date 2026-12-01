<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    /**
     * Every seeder runs in every environment: each one decides what it seeds in production.
     *
     * @var array<class-string<Seeder>>
     */
    private const array SEEDERS = [
        AdminSeeder::class,
        PropertySeeder::class,
        AmenitySeeder::class,
        PricingDetailSeeder::class,
        PropertyMessageSeeder::class,
        InquirySeeder::class,
        ContactMessageSeeder::class,
        SubscriberSeeder::class,
    ];

    public function run(): void
    {
        foreach (self::SEEDERS as $seeder) {
            $this->call($seeder);
        }
    }
}
