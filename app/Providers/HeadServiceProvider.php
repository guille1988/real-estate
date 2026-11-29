<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\PageEnum;
use App\Extensions\Head\ConfigurePageHead;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Laravel\Head\Enums\OgType;
use Laravel\Head\Enums\TwitterCard;
use Laravel\Head\ErrorPages;
use Laravel\Head\Facades\Head;
use Laravel\Head\HeadBuilder;
use Symfony\Component\HttpFoundation\Response;

final class HeadServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureErrors();
        $this->configurePages();
    }

    private function configureDefaults(): void
    {
        $name = config()->string('app.name');

        $logo = str('real_estate_logo')
            ->append('.', config()->string('images.default_format'))
            ->toString();

        Head::defaults(function (HeadBuilder $head) use ($name, $logo): void {
            $head->title($name, suffix: " - $name")
                ->description('Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.')
                ->canonical()
                ->og(type: OgType::Website, siteName: $name)
                ->ogImage(Storage::disk('assets')->url($logo), alt: $name)
                ->twitter(card: TwitterCard::SummaryWithLargeImage);
        });
    }

    private function configureErrors(): void
    {
        Head::errors(function (ErrorPages $errors): void {
            collect(Response::$statusTexts)
                ->filter(fn (string $text, int $status): bool => $status >= Response::HTTP_BAD_REQUEST)
                ->each(function (string $text, int $status) use ($errors): void {
                    $errors->status($status, title: $text);
                });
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
