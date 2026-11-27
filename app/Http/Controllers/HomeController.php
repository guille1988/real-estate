<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CacheTagEnum;
use App\Enums\PageEnum;
use App\Http\Requests\HomeRequest;
use App\Http\Resources\IndexPropertyResource;
use App\Models\Faq;
use App\Models\Property;
use App\Models\Testimonial;
use App\Support\AssetHelper;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Inertia\Response;
use Throwable;

final class HomeController
{
    /**
     * @throws Throwable
     */
    public function __invoke(HomeRequest $request): Response
    {
        $data = $request->toData();

        $assets = cache()
            ->rememberWithTtl('home_assets', function (): array {

                /**
                 * @var array<string, string> $assets
                 */
                $assets = app()->call(AssetHelper::class, [
                    'asset' => 'blue_building',
                ]);

                return $assets;
            });

        $testimonials = cache()
            ->rememberWithTtl('testimonials', function (): ResourceCollection {
                return Testimonial::query()
                    ->get([
                        'id',
                        'uuid',
                        'name',
                        'thumbnail',
                        'location',
                        'title',
                        'description',
                    ])->toResourceCollection();
            });

        return inertia()->render(PageEnum::Home->value, [
            'assets' => fn (): array => $assets,
            'properties' => fn (): LengthAwarePaginator => cache()->rememberUnlessEmpty(
                $data->getCacheKey(),
                fn (): LengthAwarePaginator => Property::query()
                    ->featured()
                    ->paginate(20, page: $data->page)
                    ->through(function (Property $property): array {
                        return $property->toResource(IndexPropertyResource::class)->resolve();
                    }),
                CacheTagEnum::Properties,
            ),
            'page' => fn (): ?int => $data->page,
            'testimonials' => fn (): ResourceCollection => $testimonials,
            'faq' => fn (): ResourceCollection => cache()
                ->rememberWithTtl('faq', function (): ResourceCollection {
                    return Faq::query()
                        ->with('faqItems:id,uuid,subtitle,paragraphs,faq_id')
                        ->get([
                            'id',
                            'uuid',
                            'title',
                            'description',
                        ])->toResourceCollection();
                }),
        ]);
    }
}
