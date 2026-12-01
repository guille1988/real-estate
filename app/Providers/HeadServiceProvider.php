<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\AssetEnum;
use App\Enums\PageEnum;
use App\Extensions\Head\ConfigurePageHead;
use Illuminate\Support\ServiceProvider;
use Laravel\Head\Enums\OgType;
use Laravel\Head\Enums\TwitterCard;
use Laravel\Head\Facades\Head;
use Laravel\Head\HeadBuilder;

final class HeadServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configurePages();
    }

    private function configureDefaults(): void
    {
        $name = config()->string('app.name');

        $logo = AssetEnum::Logo->getUrl();

        Head::defaults(function (HeadBuilder $head) use ($name, $logo): void {
            $head->title($name, suffix: " - $name")
                ->canonical()
                ->og(type: OgType::Website, siteName: $name)
                ->ogImage($logo, alt: $name)
                ->twitter(card: TwitterCard::SummaryWithLargeImage);
        });
    }

    private function configurePages(): void
    {
        // Inertia hands every page it renders to this transformer, so the head is set the moment the page is known.
        inertia()->transformComponentUsing(function (PageEnum $page): PageEnum {
            app()->call(ConfigurePageHead::class, ['page' => $page]);

            return $page;
        });
    }
}
