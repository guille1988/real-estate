<?php

declare(strict_types=1);

namespace App\Enums;

// The groups of people the site lists, each one a group of lang/ that holds them under a key of their own.
enum PeopleGroupEnum: string
{
    case Team = 'team';
    case Testimonials = 'testimonials';

    /**
     * The photo of every person of the group, under the key the group gives that person, which is the name of the file.
     *
     * @return array<string, string>
     */
    public function getPhotoUrls(): array
    {
        $people = collect((array) trans()->get($this->value))
            ->keys()
            ->map(fn (int|string $person): AssetEnum => AssetEnum::from((string) $person))
            ->all();

        return AssetEnum::getUrls(...$people);
    }
}
