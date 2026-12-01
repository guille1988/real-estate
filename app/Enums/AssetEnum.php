<?php

declare(strict_types=1);

namespace App\Enums;

use Illuminate\Support\Facades\Storage;

// The fixed images of the site, kept in the assets disk; the value is the name of its file.
enum AssetEnum: string
{
    case Logo = 'real_estate_logo';
    case UserPlaceholder = 'user_placeholder';
    case BlueBuilding = 'blue_building';
    case House = 'house';
    case Office = 'office';
    case Team = 'team';
    case WorkingTeam = 'working_team';
    case TeamManPortrait = 'team_man_portrait';
    case TeamWomanPortrait = 'team_woman_portrait';
    case Handshake = 'handshake';

    case MaxMitchell = 'max_mitchell';
    case SarahJohnson = 'sarah_johnson';
    case DavidBrown = 'david_brown';
    case MichaelTurner = 'michael_turner';
    case IanMcHill = 'ian_mc_hill';
    case DevonMills = 'devon_mills';

    case WadeWarren = 'wade_warren';
    case EmelieThompson = 'emelie_thompson';
    case JohnMans = 'john_mans';
    case DevonAckley = 'devon_ackley';
    case JamesHogan = 'james_hogan';

    /**
     * The url of each of the given images, under the name of its file, which is the name the page reads it by.
     *
     * @return array<string, string>
     */
    public static function getUrls(self ...$assets): array
    {
        return collect($assets)
            ->mapWithKeys(fn (self $asset): array => [$asset->value => $asset->getUrl()])
            ->all();
    }

    public function getUrl(): string
    {
        $fileName = str($this->value)
            ->append('.', config()->string('images.default_format'))
            ->toString();

        return Storage::disk('assets')->url($fileName);
    }
}
