<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

final class TeamSeeder extends Seeder
{
    /**
     * @var array<int, array<string, string>>
     */
    private const array TEAM = [
        [
            'name' => 'Max Mitchell',
            'position' => 'Founder',
            'thumbnail' => 'thumbnails/max_mitchell.jpg',
        ],
        [
            'name' => 'Sarah Johnson',
            'position' => 'Chief Real Estate Officer',
            'thumbnail' => 'thumbnails/sarah_johnson.jpg',
        ],
        [
            'name' => 'David Brown',
            'position' => 'Head of Property Management',
            'thumbnail' => 'thumbnails/david_brown.jpg',
        ],
        [
            'name' => 'Michael Turner',
            'position' => 'Legal Counsel',
            'thumbnail' => 'thumbnails/michael_turner.jpg',
        ],
        [
            'name' => 'Ian McHill',
            'position' => 'Accountant',
            'thumbnail' => 'thumbnails/ian_mc_hill.jpg',
        ],
        [
            'name' => 'Devon Mills',
            'position' => 'Surveyor',
            'thumbnail' => 'thumbnails/devon_mills.jpg',
        ],
    ];

    public function run(): void
    {
        $isProduction = app()->isProduction();

        $hasContent = Team::query()->exists();

        // Production keeps the content it already has, and never deletes its images.
        if ($isProduction && $hasContent) {
            return;
        }

        if (! $isProduction) {
            $this->deleteCurrentTeam();
        }

        $this->copyTeamToSeed();
        $this->seedTeam();
    }

    private function deleteCurrentTeam(): void
    {
        File::deleteDirectory(storage_path('app/public/team'));
    }

    private function copyTeamToSeed(): void
    {
        File::copyDirectory(
            storage_path('app/private/seeders/team'),
            storage_path('app/public/team'),
        );
    }

    private function seedTeam(): void
    {
        Team::query()
            ->fillAndInsert(self::TEAM);
    }
}
