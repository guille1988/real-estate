<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AssetEnum;
use App\Enums\PageEnum;
use App\Models\Client;
use App\Models\Team;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Inertia\Response;
use Throwable;

final class AboutController
{
    /**
     * @throws Throwable
     */
    public function __invoke(): Response
    {
        $assets = cache()
            ->rememberWithTtl('about_assets', fn (): array => AssetEnum::getUrls(AssetEnum::House));

        $team = cache()
            ->rememberWithTtl('team', function (): ResourceCollection {
                return Team::query()
                    ->get([
                        'id',
                        'uuid',
                        'name',
                        'position',
                        'thumbnail',
                    ])->toResourceCollection();
            });

        $clients = cache()
            ->rememberWithTtl('clients', function (): ResourceCollection {
                return Client::query()
                    ->get([
                        'id',
                        'uuid',
                        'since',
                        'url',
                        'company',
                        'domain',
                        'category',
                        'opinion',
                    ])->toResourceCollection();
            });

        return inertia()->render(PageEnum::About, [
            'assets' => fn (): array => $assets,
            'team' => fn (): array => $team,
            'clients' => fn (): array => $clients,
        ]);
    }
}
