<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ImageQualityEnum;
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
            'thumbnail' => 'max_mitchell',
        ],
        [
            'name' => 'Sarah Johnson',
            'position' => 'Chief Real Estate Officer',
            'thumbnail' => 'sarah_johnson',
        ],
        [
            'name' => 'David Brown',
            'position' => 'Head of Property Management',
            'thumbnail' => 'david_brown',
        ],
        [
            'name' => 'Michael Turner',
            'position' => 'Legal Counsel',
            'thumbnail' => 'michael_turner',
        ],
        [
            'name' => 'Ian McHill',
            'position' => 'Accountant',
            'thumbnail' => 'ian_mc_hill',
        ],
        [
            'name' => 'Devon Mills',
            'position' => 'Surveyor',
            'thumbnail' => 'devon_mills',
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

    // A thumbnail is kept in the low quality, so its file has the extension of that format.
    private function seedTeam(): void
    {
        $extension = ImageQualityEnum::Low->getFormat()->getExtension();

        $rows = collect(self::TEAM)
            ->map(function (array $member) use ($extension): array {
                /**
                 * @var string $thumbnail
                 */
                $thumbnail = data_get($member, 'thumbnail');

                return [...$member, 'thumbnail' => $thumbnail.$extension];
            })
            ->all();

        Team::query()
            ->fillAndInsert($rows);
    }
}
