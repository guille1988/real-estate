<?php

declare(strict_types=1);

use App\Enums\AssetEnum;
use App\Enums\PeopleGroupEnum;

it('answers the photo of every person of the group, under the key the group gives that person', function (PeopleGroupEnum $group): void {
    $people = collect((array) trans()->get($group->value))
        ->keys()
        ->map(fn (int|string $person): string => (string) $person);

    $urls = $people->mapWithKeys(fn (string $person): array => [$person => AssetEnum::from($person)->getUrl()]);

    expect($group->getPhotoUrls())->toBe($urls->all());
})->with(PeopleGroupEnum::cases());
