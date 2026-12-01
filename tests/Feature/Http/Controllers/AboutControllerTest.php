<?php

declare(strict_types=1);

use App\Enums\AssetEnum;
use App\Enums\PageEnum;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\get;

it('sends the photo of every member of the team, under the key the team gives each one', function (): void {
    $members = collect((array) trans()->get('team'))
        ->keys();

    get(route('about'))
        ->assertInertia(function (Assert $page) use ($members): void {
            $page->component(PageEnum::About->value)
                ->has('teamPhotos', $members->count());

            $members->each(function (int|string $member) use ($page): void {
                $key = str((string) $member)
                    ->camel()
                    ->toString();

                $page->where("teamPhotos.$key", AssetEnum::from((string) $member)->getUrl());
            });
        });
});
