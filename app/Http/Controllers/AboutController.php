<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PageEnum;
use App\Enums\PeopleGroupEnum;
use Inertia\Response;
use Throwable;

final class AboutController
{
    /**
     * @throws Throwable
     */
    public function __invoke(): Response
    {
        return inertia()->render(PageEnum::About, [
            'assets' => PageEnum::About->getAssetUrls(...),
            'team_photos' => PeopleGroupEnum::Team->getPhotoUrls(...),
        ]);
    }
}
