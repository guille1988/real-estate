<?php

declare(strict_types=1);

use App\Enums\AssetEnum;
use App\Enums\PageEnum;

it('answers the url of every fixed image a page shows, under the name of its file', function (PageEnum $page, AssetEnum ...$assets): void {
    expect($page->getAssetUrls())->toBe(AssetEnum::getUrls(...$assets));
})->with([
    'home' => [PageEnum::Home, AssetEnum::BlueBuilding],
    'about' => [PageEnum::About, AssetEnum::House],
    'contact' => [
        PageEnum::Contact,
        AssetEnum::Office,
        AssetEnum::Team,
        AssetEnum::WorkingTeam,
        AssetEnum::TeamManPortrait,
        AssetEnum::TeamWomanPortrait,
        AssetEnum::Handshake,
    ],
    'a page with none' => [PageEnum::Properties],
]);
