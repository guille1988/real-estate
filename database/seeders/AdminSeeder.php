<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Data\AdminCredentialsData;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Throwable;

final class AdminSeeder extends Seeder
{
    /**
     * @throws Throwable
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->ensureAdministratorExists();

            return;
        }

        // The users are made again, so the thumbnails of the ones before are left without a record.
        $this->deleteCurrentThumbnails();

        User::factory()
            ->admin()
            ->create();
    }

    private function deleteCurrentThumbnails(): void
    {
        File::deleteDirectory(storage_path('app/public/users'));
    }

    /**
     * Production has no Faker, so the factory cannot run there; and it must
     * keep what already exists. The administrator is created only when the
     * application has none, whatever email the existing one uses now.
     *
     * @throws Throwable
     */
    private function ensureAdministratorExists(): void
    {
        $hasAdministrator = User::query()
            ->where('is_admin', true)
            ->exists();

        if ($hasAdministrator) {
            return;
        }

        $credentials = AdminCredentialsData::fromConfig();

        $emailBelongsToAnotherUser = User::query()
            ->where('email', $credentials->email)
            ->exists();

        throw_if(
            $emailBelongsToAnotherUser,
            "There is no administrator, and $credentials->email belongs to a user who is not one.",
        );

        User::query()
            ->create([
                ...$credentials->toArray(),
                'is_admin' => true,
            ]);
    }
}
